<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AdsbLolFlightService
{
    private const AIRPORT_ICAO_BY_IATA = [
        'AKL' => 'NZAA', 'AMS' => 'EHAM', 'ATL' => 'KATL', 'BCN' => 'LEBL',
        'BKK' => 'VTBS', 'BOM' => 'VABB', 'BOS' => 'KBOS', 'CDG' => 'LFPG',
        'CPT' => 'FACT', 'DEL' => 'VIDP', 'DFW' => 'KDFW', 'DOH' => 'OTHH',
        'DXB' => 'OMDB', 'EZE' => 'SAEZ', 'FCO' => 'LIRF', 'FRA' => 'EDDF',
        'GRU' => 'SBGR', 'HKG' => 'VHHH', 'HND' => 'RJTT', 'ICN' => 'RKSI',
        'IST' => 'LTFM', 'JFK' => 'KJFK', 'JNB' => 'FAOR', 'LAX' => 'KLAX',
        'LGA' => 'KLGA', 'LGW' => 'EGKK', 'LHR' => 'EGLL', 'MAD' => 'LEMD',
        'MEL' => 'YMML', 'MEX' => 'MMMX', 'MIA' => 'KMIA', 'MUC' => 'EDDM',
        'NRT' => 'RJAA', 'ORD' => 'KORD', 'ORY' => 'LFPO', 'SEA' => 'KSEA',
        'SIN' => 'WSSS', 'SFO' => 'KSFO', 'SYD' => 'YSSY', 'YYZ' => 'CYYZ',
    ];

    private const AIRLINE_ICAO_BY_IATA = [
        'AA' => 'AAL', 'AC' => 'ACA', 'AF' => 'AFR', 'AI' => 'AIC',
        'AS' => 'ASA', 'BA' => 'BAW', 'B6' => 'JBU', 'DL' => 'DAL',
        'EK' => 'UAE', 'ET' => 'ETH', 'EY' => 'ETD', 'FR' => 'RYR',
        'IB' => 'IBE', 'JL' => 'JAL', 'KL' => 'KLM', 'LH' => 'DLH',
        'LX' => 'SWR', 'MH' => 'MAS', 'NH' => 'ANA', 'QF' => 'QFA',
        'QR' => 'QTR', 'S7' => 'SBI', 'SQ' => 'SIA', 'TK' => 'THY',
        'UA' => 'UAL', 'VS' => 'VIR', 'WN' => 'SWA', 'W6' => 'WZZ',
        'U2' => 'EZY',
    ];

    public static function supportedIataAirports(): array
    {
        return array_keys(self::AIRPORT_ICAO_BY_IATA);
    }

    public static function supportedIataAirportHelp(): string
    {
        return implode(', ', self::supportedIataAirports());
    }

    public function findFlight(string $query): array
    {
        $normalized = Str::upper(preg_replace('/[\s-]+/', '', trim($query)) ?? '');
        $endpoint = preg_match('/^[A-F0-9]{6}$/', $normalized)
            ? 'hex'
            : 'callsign';
        $identifier = $endpoint === 'callsign'
            ? $this->toIcaoCallsign($normalized)
            : $normalized;

        $data = Cache::remember(
            "adsb-lol:{$endpoint}:".Str::lower($identifier),
            now()->addSeconds(15),
            fn () => $this->getJson("/v2/{$endpoint}/".rawurlencode($identifier)),
        );

        return [
            'type' => 'flight',
            'query' => $query,
            'searched_as' => $identifier,
            'updated_at' => now()->toIso8601String(),
            'aircraft' => $this->formatAircraft($data['ac'] ?? []),
        ];
    }

    public function findAirport(string $query): array
    {
        $code = Str::upper(trim($query));
        $icao = self::AIRPORT_ICAO_BY_IATA[$code] ?? $code;
        $airport = Cache::remember(
            'adsb-lol:airport:'.Str::lower($icao),
            now()->addDays(30),
            fn () => $this->getJson('/api/0/airport/'.rawurlencode($icao)),
        );

        if (! is_array($airport) || ! is_numeric($airport['lat'] ?? null) || ! is_numeric($airport['lon'] ?? null)) {
            throw new FlightDataUnavailableException('Airport details are not available from the flight-data provider.');
        }

        $radius = 25;
        $aircraftData = Cache::remember(
            "adsb-lol:nearby:{$icao}:{$radius}",
            now()->addSeconds(15),
            fn () => $this->getJson(sprintf(
                '/v2/point/%s/%s/%d',
                $airport['lat'],
                $airport['lon'],
                $radius,
            )),
        );

        return [
            'type' => 'airport',
            'query' => $code,
            'airport' => [
                'iata' => $airport['iata'] ?? $code,
                'icao' => $airport['icao'] ?? $icao,
                'name' => $airport['name'] ?? $code,
                'location' => $airport['location'] ?? null,
                'country' => $airport['countryiso2'] ?? null,
                'lat' => (float) $airport['lat'],
                'lon' => (float) $airport['lon'],
            ],
            'radius_nm' => $radius,
            'updated_at' => now()->toIso8601String(),
            'aircraft' => $this->formatAircraft($aircraftData['ac'] ?? []),
        ];
    }

    private function toIcaoCallsign(string $flightNumber): string
    {
        if (preg_match('/^([A-Z0-9]{2})(\d{1,4}[A-Z]?)$/', $flightNumber, $matches)) {
            $icaoPrefix = trim(self::AIRLINE_ICAO_BY_IATA[$matches[1]] ?? '');

            if ($icaoPrefix !== '') {
                return $icaoPrefix.$matches[2];
            }
        }

        return $flightNumber;
    }

    private function getJson(string $path): array
    {
        try {
            $response = Http::acceptJson()
                ->withUserAgent('WayfareFlightTracker/1.0')
                ->connectTimeout(5)
                ->timeout(10)
                ->get(rtrim(config('services.adsb_lol.base_url'), '/').$path);
        } catch (ConnectionException $exception) {
            throw new FlightDataUnavailableException('The live flight-data service could not be reached. Please try again shortly.', previous: $exception);
        }

        $this->ensureSuccessful($response);

        $data = $response->json();

        if (! is_array($data)) {
            throw new FlightDataUnavailableException('The live flight-data service returned an unreadable response.');
        }

        return $data;
    }

    private function ensureSuccessful(Response $response): void
    {
        if ($response->status() === 420 || $response->status() === 429) {
            throw new FlightDataUnavailableException('The flight-data service is temporarily rate-limited. Please wait a moment and try again.');
        }

        if ($response->serverError()) {
            throw new FlightDataUnavailableException('The live flight-data service is temporarily unavailable. Please try again shortly.');
        }

        if ($response->status() === 404) {
            throw new FlightIdentifierNotFoundException('No airport was found for that ICAO code. Try a four-letter ICAO code such as EGLL, or a supported IATA code such as LHR.');
        }

        if ($response->clientError()) {
            throw new FlightDataUnavailableException('The flight-data service could not find that identifier. Check the flight callsign, aircraft hex code, or airport code.');
        }
    }

    private function formatAircraft(array $aircraft): array
    {
        return collect($aircraft)
            ->filter(fn ($item) => is_array($item))
            ->take(20)
            ->map(fn (array $item) => [
                'callsign' => trim((string) ($item['flight'] ?? '')) ?: null,
                'registration' => $item['r'] ?? null,
                'icao_hex' => isset($item['hex']) ? Str::upper($item['hex']) : null,
                'aircraft_type' => $item['t'] ?? $item['type'] ?? null,
                'latitude' => is_numeric($item['lat'] ?? null) ? (float) $item['lat'] : null,
                'longitude' => is_numeric($item['lon'] ?? null) ? (float) $item['lon'] : null,
                'altitude_ft' => is_numeric($item['alt_baro'] ?? null) ? (int) $item['alt_baro'] : null,
                'on_ground' => ($item['alt_baro'] ?? null) === 'ground',
                'ground_speed_kt' => is_numeric($item['gs'] ?? null) ? (int) round($item['gs']) : null,
                'heading_deg' => is_numeric($item['track'] ?? null) ? (int) round($item['track']) : null,
                'squawk' => $item['squawk'] ?? null,
                'last_seen_seconds' => is_numeric($item['seen'] ?? null) ? (int) round($item['seen']) : null,
            ])
            ->values()
            ->all();
    }
}
