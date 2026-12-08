<?php

namespace App\Http\Controllers;

use App\DTO\AddPlantData;
use App\Http\Requests\AddPlantRequest;
use Illuminate\Http\Request;

class PlantController extends Controller
{
    public function addPlant(AddPlantRequest $request)
    {
        $data = $request->validated();
        $dto = AddPlantData::fromArray($data);
        return ['data' => $data];
    }

    public function updatePlant(Request $request)
    {
        $data = $request->all();
        return ['data' => $data];
    }

    public function deletePlant(Request $request)
    {
        $data = $request->all();
        return ['data' => $data];
    }
}
