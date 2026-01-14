<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\PreventDemoModeChanges;
use App;

class LandRecords extends Model
{
  use PreventDemoModeChanges;

  protected $fillable = [
        'document_number',
        'deed_date',
        'type_of_deed',
    ];

  //
}

