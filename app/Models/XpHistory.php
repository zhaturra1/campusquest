<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class XpHistory extends Model
{
    protected $fillable = ['user_id', 'source_type', 'source_id', 'description', 'amount'];
}
