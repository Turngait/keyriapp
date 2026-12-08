<?php

namespace App\DTO;

final readonly class AddPlantData
{
    public function __construct(
         public string $title,
         public ?string $description,
         public int $user_id,
         public ?string $species,
         public ?string $genus,
         public ?string $family,
         public ?string $order,
         public ?string $class,
         public ?string $division,
         public ?string $kingdom,
         public string $state,
         public ?string $gone_date,
         public ?string $start_date,
         public ?string $watering_info,
         public ?string $soil_info,
         public ?string $other_info,
         public ?string $fertilize_info,
         public int $field_id
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            title: $data['title'],
            description: $data['description'] ?? null,
            user_id: $data['user_id'],
            species: $data['species'] ?? null,
            genus: $data['genus'] ?? null,
            family: $data['family'] ?? null,
            order: $data['order'] ?? null,
            class: $data['class'] ?? null,
            division: $data['division'] ?? null,
            kingdom: $data['kingdom'] ?? null,
            state: $data['state'],
            gone_date: $data['gone_date'] ?? null,
            start_date: $data['start_date'] ?? null,
            watering_info: $data['watering_info'] ?? null,
            soil_info: $data['soil_info'] ?? null,
            other_info: $data['other_info'] ?? null,
            fertilize_info: $data['fertilize_info'] ?? null,
            field_id: $data['field_id']
        );
    }
}