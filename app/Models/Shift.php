<?php

namespace App\Models;

use Database\Factories\ShiftFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Shift extends Model
{
    /** @use HasFactory<ShiftFactory> */
    use HasFactory, Notifiable;

    protected $table = 'shifts';
    protected $primaryKey = 'id';
    public $timestamps = true;
    protected $fillable = [
        'name',
        'description',
        'entry',
        'ending'
    ];

}
