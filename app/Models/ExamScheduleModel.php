<?php

namespace App\Models;

use CodeIgniter\Model;

class ExamScheduleModel extends Model
{
    protected $table            = 'exam_schedules';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'bank_id',
        'exam_name',
        'start_time',
        'end_time',
        'duration_minutes',
        'target_classes_json',
        'target_rooms_json',
        'token',
        'randomize_questions',
        'randomize_options',
        'show_score',
        'max_violations',
        'is_active',
    ];
    protected $useTimestamps = true;
}
