<?php

namespace App\Http\Resources\V2;

use Illuminate\Http\Resources\Json\ResourceCollection;

class StudentCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => $this->collection->map(function($data) {
                return [
                    'id' => $data->id,
                    'name' => $data->name,
                    'roll' => $data->roll,
                    'dob' => $data->dob,
                    'school' => $data->school ? $data->school->name : null,
                    'campus' => $data->campus ? $data->campus->name : null,
                    'shift' => $data->shift ? $data->shift->name : null,
                    'class' => $data->class ? $data->class->name : null,
                    'section' => $data->section ? $data->section->name : null,
                    'session' => $data->section ? $data->section->name : null,
                    'address' => $data->address,
                    'image' => null
                ];
            })
        ];
    }

    public function with($request)
    {
        return [
            'result' => true,
            'status' => 200
        ];
    }
}
