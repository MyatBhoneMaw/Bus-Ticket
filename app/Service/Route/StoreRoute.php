<?php

namespace App\Service\Route;

use App\DTO\Route\StoreRouteDTO;
use App\Repositories\Route\StoreRoute as RouteStoreRoute;

class StoreRoute
{
    public function __construct(
        private RouteStoreRoute $repo
    ) {}

    public function execute(StoreRouteDTO $dto)
    {
        // Service
        return $this->repo->create([
            'from_city' => $dto->fromCity,
            'to_city' => $dto->toCity,
            'status' => 'active',
            'duration'   => $dto->duration,
        ]);
    }
}
