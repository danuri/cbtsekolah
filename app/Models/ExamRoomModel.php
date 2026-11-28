<?php

namespace App\Models;

use CodeIgniter\Model;

class ExamRoomModel extends Model
{
    protected $table            = 'exam_rooms';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['name', 'location_note', 'capacity'];
    protected $useTimestamps    = true;
}
