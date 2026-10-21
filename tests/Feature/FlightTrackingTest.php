<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FlightTrackingTest extends TestCase
{
    public function test_iata_flight_number_is_looked_up_as_live_airline_callsign(): void
    {
        Cache::flush();
        Http::fake([
            'api.adsb.lol/v2/callsign/BAW178' => Http::response([
                'ac' => [[
                    'hex' => 'abc123',
                    'flight' => 'BAW178 ',
                    'r' => 'G-ABCD',
                    't' => 'A320',
                    'lat' => 51.5,
                    'lon' => -0.4,
                    'alt_baro' => 31000,
                    'gs' => 442.6,
                    'track' => 91.2,
                    'seen' => 1.1,
                ]],
                'total' => 1,
            ]),
        ]);

        $response = $this->getJson('/flight-tracking?type=flight&query=BA178');

        $response->assertOk()
            ->assertJsonPath('type', 'flight')
            ->assertJsonPath('searched_as', 'BAW178')
            ->assertJsonPath('aircraft.0.callsign', 'BAW178')
            ->assertJsonPath('aircraft.0.icao_hex', 'ABC123')
            ->assertJsonPath('aircraft.0.altitude_ft', 31000)
            ->assertJsonPath('aircraft.0.ground_speed_kt', 443);

        Http::assertSent(fn (Request $request) => str_ends_with($request->url(), '/v2/callsign/BAW178'));
    }

    public function test_airport_lookup_returns_real_airport_and_nearby_aircraft_data(): void
    {
        Cache::flush();
        Http::fake([
            'api.adsb.lol/api/0/airport/KJFK' => Http::response([
                'iata' => 'JFK',
                'icao' => 'KJFK',
                'name' => 'John F. Kennedy International Airport',
                'location' => 'New York',
                'countryiso2' => 'US',
                'lat' => 40.6413,
                'lon' => -73.7781,
            ]),
            'api.adsb.lol/v2/point/*' => Http::response([
                'ac' => [[
                    'hex' => 'a1b2c3',
                    'flight' => 'DAL42 ',
                    'lat' => 40.7,
                    'lon' => -73.8,
                    'alt_baro' => 'ground',
                    'seen' => 2,
                ]],
            ]),
        ]);

        $response = $this->getJson('/flight-tracking?type=airport&query=JFK');

        $response->assertOk()
            ->assertJsonPath('airport.iata', 'JFK')
            ->assertJsonPath('airport.icao', 'KJFK')
            ->assertJsonPath('airport.name', 'John F. Kennedy International Airport')
            ->assertJsonPath('radius_nm', 25)
            ->assertJsonPath('aircraft.0.callsign', 'DAL42')
            ->assertJsonPath('aircraft.0.on_ground', true);

        Http::assertSentCount(2);
    }

    public function test_live_lookup_reports_provider_rate_limits(): void
    {
        Cache::flush();
        Http::fake([
            'api.adsb.lol/v2/callsign/BAW178' => Http::response(['message' => 'Rate limited'], 420),
        ]);

        $this->getJson('/flight-tracking?type=flight&query=BA178')
            ->assertStatus(503)
            ->assertJsonPath('message', 'The flight-data service is temporarily rate-limited. Please wait a moment and try again.');
    }

    public function test_airport_lookup_rejects_unsupported_iata_codes_with_guidance(): void
    {
        Http::fake();

        $this->getJson('/flight-tracking?type=airport&query=XYZ')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('query');

        Http::assertNothingSent();
    }
}
