<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class AuditLog extends Model
{
    protected $collection = 'audit_logs';
    protected $fillable = ['user_id', 'module', 'old_data', 'new_data', 'date'];
}
