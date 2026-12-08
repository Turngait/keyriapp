<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Table('fields')]
#[Fillable(['options->enabled'])]
class Field extends Model
{
    protected $fillable = [
        'id', 'title', 'description', 'user_id',
        'type', 'struct', 'date_started', 'width', 'length', 'value', 'air_capacity', 'density', 'water_yield', 'heat_capacity', 'cation_exchange_capacity',
        'osmolality', 'ph_buffering_capacity', 'respiration', 'carbon_to_nitrogen_ratio'
    ];
}
