<?php

namespace App\Http\Resources\V2;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ScheduleDetailCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => $this->collection->map(function($data) {
                return [
                    'student_id' => $data->student_id,
                    'name' => $data->student->name,
                    'roll' => $data->student->roll,
                    'shift' => $data->student->shift ? $data->student->shift->name : null,
                    'class' => $data->student->class ? $data->student->class->name : null,
                    'section' => $data->student->section ? $data->student->section->name : null,
                    'status' => $data->status,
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
