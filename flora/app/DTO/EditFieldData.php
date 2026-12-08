<?php

namespace App\DTO;

final readonly class EditFieldData
{
    public function __construct(
        public int $id,
        public string $title,
        public string $description,
        public int $user_id,
        public ?float $width,
        public ?float $length,
        public ?float $value,
        public int $type,
        public string $struct,
        public string $date_started,
        public ?float $air_capacity,
        public ?float $density,
        public ?float $water_yield,
        public ?float $heat_capacity,
        public ?int $cation_exchange_capacity,
        public ?float $osmolality,
        public ?float $ph_buffering_capacity,
        public ?float $respiration,
        public ?string $carbon_to_nitrogen_ratio,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            title: $data['title'],
            description: $data['description'],
            user_id: $data['user_id'],
            width: $data['width'] ?? null,
            length: $data['length'] ?? null,
            value: $data['value'] ?? null,
            type: $data['type'],
            struct: $data['struct'],
            date_started: $data['date_started'],
            air_capacity: $data['air_capacity'] ?? null,
            density: $data['density'] ?? null,
            water_yield: $data['water_yield'] ?? null,
            heat_capacity: $data['heat_capacity'] ?? null,
            cation_exchange_capacity: $data['cation_exchange_capacity'] ?? null,
            osmolality: $data['osmolality'] ?? null,
            ph_buffering_capacity: $data['ph_buffering_capacity'] ?? null,
            respiration: $data['respiration'] ?? null,
            carbon_to_nitrogen_ratio: $data['carbon_to_nitrogen_ratio'] ?? null,
        );
    }
}