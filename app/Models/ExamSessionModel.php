<?php

namespace App\Models;

use CodeIgniter\Model;

class ExamSessionModel extends Model
{
    protected $table            = 'exam_sessions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'schedule_id',
        'student_id',
        'room_id',
        'started_at',
        'finished_at',
        'last_sync_at',
        'status',
        'violation_count',
        'question_order_json',
        'answers_json',
        'essay_scores_json',
        'objective_score',
        'essay_score',
        'final_score',
        'grading_status',
    ];
    protected $useTimestamps = true;
}
