<?php

namespace App\Models;

use CodeIgniter\Model;

class QuestionBankModel extends Model
{
    protected $table            = 'question_banks';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'teacher_id',
        'subject_id',
        'title',
        'grade_level',
        'description',
        'status',
        'total_questions',
        'total_weight',
        'has_essay',
        'cache_version',
    ];
    protected $useTimestamps = true;
}
