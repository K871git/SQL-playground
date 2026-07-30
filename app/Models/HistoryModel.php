<?php

namespace App\Models;

use CodeIgniter\Model;

class HistoryModel extends Model
{
    protected $table         = 'query_history';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $dateFormat    = 'datetime';

    protected $allowedFields = [
        'sql_query',
        'row_count',
        'execution_time',
        'status',
        'error_message',
    ];
}
