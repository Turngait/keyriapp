<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Table('plants')]
#[Fillable(['options->enabled'])]
class Plant extends Model
{
    protected $fillable = [
        'id', 'title', 'description', 'user_id',
        'species', 'genus', 'family', 'order', 'class', 'division', 'kingdom', 'state', 'gone_date', 'start_date', 'watering_info',
        'soil_info', 'other_info', 'fertilize_info', 'field_id'
    ];
}
