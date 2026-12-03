<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $fillable = [
        'assignment_id',
        'student_name',
        'submission_text',
        'file_path',
        'status'
    ];

    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }
}
