<?php

namespace App\Http\Controllers;

use App\Services\BreweryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BreweryController extends Controller
{
    /**
     * @var BreweryService
     */
    private BreweryService $breweryService;

    /**
     * 
     * @param BreweryService $breweryService
     */
    public function __construct(BreweryService $breweryService)
    {
        $this->breweryService = $breweryService;
    }

    /**
     * Endpoint per recuperare la lista paginata di tutte le birre
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'page' => 'sometimes|integer|min:1',
            'per_page' => 'sometimes|integer|min:1|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 20);

            $breweries = $this->breweryService->getBreweries($page, $perPage);

            return response()->json([
                'success' => true,
                'data' => $breweries,
                'pagination' => [
                    'page' => (int) $page,
                    'per_page' => (int) $perPage,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching breweries',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Endpoint per recuperare una singola birra per ID
     * 
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        try {
            $brewery = $this->breweryService->getBreweryById($id);

            if (!$brewery) {
                return response()->json([
                    'success' => false,
                    'message' => 'Brewery not found',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $brewery,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching brewery',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
