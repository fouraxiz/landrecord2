<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\PreventDemoModeChanges;
use App;

class LandDocuments extends Model
{

  // LandDocument.php

  use PreventDemoModeChanges;

 public function documentType()
{
    return $this->belongsTo(DocumentTypes::class, 'document_type_id');
}


public function getDonerNamesAttribute()
{
    return explode(',', $this->doner_name);
}


}



