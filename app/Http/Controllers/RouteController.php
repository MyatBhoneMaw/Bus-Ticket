<?php

namespace App\Http\Controllers;

use App\DTO\Route\StoreRouteDTO;
use App\Http\Requests\RouteStoreRequest;
use App\Repositories\Route\RouteList;
use App\Repositories\Route\StoreRoute;
use App\Service\Route\StoreRoute as RouteStoreRoute;
use Exception;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    public function index(Request $request, RouteList $execute)
    {
        try {
            $routeList = $execute->execute($request);

            return response()->json([
                'success' => true,
                'data' => $routeList,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something is wrong',
            ], 500);
        }
    }

    public function store(
        RouteStoreRequest $request,
        RouteStoreRoute $service
    ) {
        $route = $service->execute(
            $request->toDTO()
        );

        return response()->json($route);
    }

    public function show($id)
    {
        // $data = 
    }
}
