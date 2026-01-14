<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\PreventDemoModeChanges;
use App;

class DocumentTypes extends Model
{
  use PreventDemoModeChanges;

}

