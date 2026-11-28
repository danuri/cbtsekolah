<?php

namespace App\Models;

use CodeIgniter\Model;

class QuestionModel extends Model
{
    protected $table            = 'questions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'bank_id',
        'stimulus_id',
        'order_no',
        'question_type',
        'question_text',
        'media_path',
        'options_json',
        'answer_key_json',
        'weight',
    ];
    protected $useTimestamps = true;
}
