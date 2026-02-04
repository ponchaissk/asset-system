<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetType extends Model
{
    //
public function assetLists()
{
    return $this->hasMany(AssetList::class);
}
    }
