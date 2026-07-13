<?php

namespace App\DTO;

readonly class TelegramUserDTO
{
    public function __construct(
        public ?string $name = null,
        public ?string $phone = null,
        public ?string $address = null,
        public ?string $city = null,
        public mixed $photo = null,
        
    ) {}

    public static function fromRequest($request): self
    {
        return new self(
            $request->name,
            $request->phone,
            $request->address,
            $request->city,
            $request->file('photo'),
            
        );
    }
}