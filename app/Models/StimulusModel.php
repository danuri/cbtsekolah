<?php

namespace App\Models;

use CodeIgniter\Model;

class StimulusModel extends Model
{
    protected $table            = 'stimuli';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['bank_id', 'title', 'content_html', 'media_path'];
    protected $useTimestamps    = true;
}
