<?php

namespace App\DTO\Route;

class StoreRouteDTO
{
    public function __construct(
        public string $fromCity,
        public string $toCity,
        public string $duration
    ) {}

    public static function fromRequest($request): self
    {
        return new self(
            fromCity: $request->from_city,
            toCity: $request->to_city,
            duration: $request->duration
        );
    }
}
