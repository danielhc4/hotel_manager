<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChecklistNotes extends Model
{
    /** @use HasFactory<\Database\Factories\ChecklistNotesFactory> */
    use HasFactory;

    protected $table = 'checklist_notes';
    protected $primaryKey = 'id';
    public $timestamps = true;
    protected $fillable = ['checklist_id', 'employees_id', 'note'];

    public function checklist() {
        return $this->belongsTo(Checklist::class, 'checklist_id', 'id');
    }
}
