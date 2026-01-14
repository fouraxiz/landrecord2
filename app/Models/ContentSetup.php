<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\PreventDemoModeChanges;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContentSetup extends Model
{
    use PreventDemoModeChanges;
    protected $table = 'setup_contents';
  
}
