<?php

namespace App\Http\Controllers;

use App\DTO\AddFieldData;
use Illuminate\Http\Request;
use App\Http\Requests\AddFieldRequest;
use App\Services\FieldsServices;

class FieldController extends Controller
{
    public function add(AddFieldRequest $request)
    {
        $date = $request->validated();
        $dto = AddFieldData::fromArray($date);
        $service = new FieldsServices();
        return $service->createFiled($dto);
    }

    public function edit(Request $request)
    {
        $date = $request->all();
        return ['data' => $date];
    }

    public function delete(Request $request)
    {
        $date = $request->all();
        return ['data' => $date];
    }
}
