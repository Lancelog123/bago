<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BreederStockingLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'pond_id',
        'species',
        'quantity',
        'male_quantity',
        'female_quantity',
        'action_date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pond()
    {
        return $this->belongsTo(Pond::class);
    }
}
