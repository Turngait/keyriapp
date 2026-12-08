<?php

namespace App\Http\Controllers;

use App\DTO\AddFieldData;
use App\DTO\DeleteFieldData;
use App\DTO\EditFieldData;
use App\Http\Requests\AddFieldRequest;
use App\Http\Requests\DeleteFieldRequest;
use App\Http\Requests\EditFieldRequest;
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

    public function edit(EditFieldRequest $request)
    {
        $date = $request->validated();
        $dto = EditFieldData::fromArray($date);
        $service = new FieldsServices();
        return $service->updateField($dto);
    }

    public function delete(DeleteFieldRequest $request)
    {
        $date = $request->validated();
        $dto = DeleteFieldData::fromArray($date);
        $service = new FieldsServices();
        return $service->deleteField($dto);
    }
}
