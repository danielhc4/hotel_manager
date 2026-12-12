<?php

namespace App\Models;

use Database\Factories\ChecklistFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Checklist extends Model
{
    /** @use HasFactory<ChecklistFactory> */
    use HasFactory;

    protected $table = 'checklist';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = ['activities_id', 'employees_id', 'reminder', 'completed'];

    /**
     * @return BelongsTo<Activity, $this>
     */
    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class, 'activities_id', 'id');
    }
}
