<?php

namespace App\DTO;

readonly class ProductDTO
{
    public function __construct(
        public ?string $name = null,
        public ?string $price = null,
        public ?string $description = null,
        public ?string $address = null,
        public ?string $region = null,
        public ?string $kg = null,
        public ?string $L = null,
        
    ) {}

    public static function fromRequest($request): self
    {
        return new self(
            $request->name,
            $request->price,
            $request->description,
            $request->address,
            $request->region,
            $request->kg,
            $request->L,
            
        );
    }
}