<?php

namespace App\Http\Controllers;

use App\Services\AdsbLolFlightService;
use App\Services\FlightDataUnavailableException;
use App\Services\FlightIdentifierNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class FlightTrackingController extends Controller
{
    public function __invoke(Request $request, AdsbLolFlightService $flightService): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in(['flight', 'airport'])],
            'query' => ['required', 'string', 'max:12', 'regex:/^[A-Za-z0-9 -]+$/'],
        ]);

        $query = trim($validated['query']);
        $normalizedQuery = preg_replace('/[\s-]+/', '', $query) ?? '';

        if ($normalizedQuery === '') {
            throw ValidationException::withMessages([
                'query' => 'Enter a valid flight callsign, aircraft hex code, or airport code.',
            ]);
        }

        if ($validated['type'] === 'airport' && ! preg_match('/^[A-Za-z0-9]{4}$/', $query) && ! in_array(strtoupper($query), AdsbLolFlightService::supportedIataAirports(), true)) {
            throw ValidationException::withMessages([
                'query' => 'Enter a four-letter ICAO airport code, or one of these IATA codes: '.AdsbLolFlightService::supportedIataAirportHelp().'.',
            ]);
        }

        try {
            $result = $validated['type'] === 'airport'
                ? $flightService->findAirport($query)
                : $flightService->findFlight($query);
        } catch (FlightDataUnavailableException $exception) {
            return response()->json(['message' => $exception->getMessage()], 503);
        } catch (FlightIdentifierNotFoundException $exception) {
            return response()->json(['message' => $exception->getMessage()], 404);
        }

        return response()->json($result);
    }
}
