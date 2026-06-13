<?php

namespace App\Http\Controllers;

use App\Http\Requests\RouteStoreRequest;
use App\Repositories\Route\RouteList;
use App\Repositories\Route\StoreRoute;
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

    public function store(RouteStoreRequest $request, StoreRoute $repo)
    {
        try {
            $requestData = $request->toDTO();
            $data = $repo->exectue($requestData);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something is wrong',
            ], 500);
        }
    }
}
