<?php

namespace App\Models;

use Database\Factories\BonusesTypeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class BonusesType extends Model
{
    /** @use HasFactory<BonusesTypeFactory> */
    use HasFactory, Notifiable;

    protected $table = 'bonuses_types';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = ['name', 'amount'];

    protected $casts = [
        'amount' => 'decimal:2',
    ];
}
