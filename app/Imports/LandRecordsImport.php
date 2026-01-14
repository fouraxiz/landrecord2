<?php

namespace App\Imports;

use App\Models\LandRecords;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;


class LandRecordsImport implements ToCollection, WithHeadingRow, WithValidation
{


  public function collection(Collection $rows)
{
    foreach ($rows as $row) {
        LandRecords::create([
            'document_number' => $row['document_number'] ?? null,
            'deed_date' => $row['deed_date'] ?? null,
            'type_of_deed' => $row['type_of_deed'] ?? null,
        ]);
    }
}

 public function rules(): array
    {
        return [
            // 'column_name_in_excel' => 'required|type|etc',
            '0' => 'required|string', // for column index 0
            '1' => 'required|numeric', // for column index 1
            // add other rules as per your Excel file structure
        ];
    }

}




