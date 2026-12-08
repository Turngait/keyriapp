<?php

namespace App\DTO;

final readonly class DeleteFieldData
{
    public function __construct(
        public int $id
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id']
        );
    }
}