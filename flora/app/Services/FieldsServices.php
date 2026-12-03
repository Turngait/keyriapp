<?php

namespace App\Services;

use App\Models\Field;
use App\DTO\AddFieldData;
use Illuminate\Support\Facades\DB;

class FieldsServices
{
    public function createFiled(AddFieldData $data)
    {
        try
        {
            return DB::transaction(function () use ($data) {
                $filed = Field::create([
                    'title' => $data->title,
                    'description' => $data->description,
                    'user_id' => $data->user_id,
                    'width' => $data->width,
                    'length' => $data->length,
                    'type' => $data->type,
                    'struct' => $data->struct,
                    'date_started' => $data->date_started,
                ]);

            return ['status' => 200, "msg" => 'Filed was added', "data" => $data];
            });
        }
        catch (\Exception $e)
        {
            return ['status' => 5000, "msg" => $e->getMessage(), "data" => null];
        }
    }
}