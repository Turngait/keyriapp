<?php

namespace App\Services;

use App\Models\Field;
use App\DTO\AddFieldData;
use App\DTO\DeleteFieldData;
use App\DTO\EditFieldData;
use Illuminate\Support\Facades\DB;

class FieldsServices
{
    public function createFiled(AddFieldData $data)
    {
        try
        {
            $old_field = $this->getFieldByTitleForUser($data->title, $data->user_id);

            if(!is_null($old_field) || !empty($old_field)) return ['status' => 4003, "msg" => 'Field already exist', "data" => null];

            return DB::transaction(function () use ($data) {
                $field = Field::create([
                    'title' => $data->title,
                    'description' => $data->description,
                    'user_id' => $data->user_id,
                    'width' => $data->width,
                    'length' => $data->length,
                    'type' => $data->type,
                    'struct' => $data->struct,
                    'date_started' => $data->date_started,
                    'air_capacity' => $data->air_capacity,
                    'density' => $data->density,
                    'water_yield' => $data->water_yield,
                    'heat_capacity' => $data->heat_capacity,
                    'cation_exchange_capacity' => $data->cation_exchange_capacity,
                    'osmolality' => $data->osmolality,
                    'ph_buffering_capacity' => $data->ph_buffering_capacity,
                    'respiration' => $data->respiration,
                    'carbon_to_nitrogen_ratio' => $data->carbon_to_nitrogen_ratio,
                ]);

            return ['status' => 200, "msg" => 'Field was added', "data" => $field];
            });
        }
        catch (\Exception $e)
        {
            return ['status' => 5000, "msg" => $e->getMessage(), "data" => null];
        }
    }

    public function updateField(EditFieldData $data)
    {
        try
        {
            $field = $this->getFieldById($data->id);
            if(is_null($field) || empty($field)) return ['status' => 4004, "msg" => 'Field does not exist', "data" => null];

            $field->title = $data->title;
            $field->description = $data->description;
            $field->user_id = $data->user_id;
            $field->width = $data->width;
            $field->length = $data->length;
            $field->type = $data->type;
            $field->struct = $data->struct;
            $field->date_started = $data->date_started;
            $field->air_capacity = $data->air_capacity;
            $field->density = $data->density;
            $field->water_yield = $data->water_yield;
            $field->heat_capacity = $data->heat_capacity;
            $field->cation_exchange_capacity = $data->cation_exchange_capacity;
            $field->osmolality = $data->osmolality;
            $field->ph_buffering_capacity = $data->ph_buffering_capacity;
            $field->respiration = $data->respiration;
            $field->carbon_to_nitrogen_ratio = $data->carbon_to_nitrogen_ratio;

            $field->save();

            return ['status' => 200, "msg" => 'Filed was updated', "data" => $data];

        }
        catch (\Exception $e)
        {
            return ['status' => 5000, "msg" => $e->getMessage(), "data" => null];
        }
    }

    public function deleteField(DeleteFieldData $data)
    {
        try
        {
            $field = $this->getFieldById($data->id);
            if(is_null($field) || empty($field)) return ['status' => 4004, "msg" => 'Field does not exist', "data" => null];

            $field->delete();
            return ['status' => 200, "msg" => 'Field was deleted', "data" => null];
        }
        catch (\Exception $e) 
        {
            return ['status' => 5000, "msg" => $e->getMessage(), "data" => null];
        }
    }

    private function getFieldByTitleForUser(string $title, int $user_id)
    {
        return Field::where('title', $title)->where('user_id', $user_id)->first();
    }

    private function getFieldById(int $id)
    {
        return Field::where('id', $id)->first();
    }
}