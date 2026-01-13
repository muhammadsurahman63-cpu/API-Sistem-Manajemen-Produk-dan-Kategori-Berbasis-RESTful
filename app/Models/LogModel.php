<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LogModel extends Model
{
    use HasFactory;

    protected $table = 'log_activity';

    protected $fillable = [
        'action',
        'table_name',
        'record_id',
        'description'
    ];

    protected $casts = [
        'record_id' => 'integer',
    ];

    protected $hidden = [
        'updated_at',
    ];

    protected function serializeDate($date)
    {
        return $date->format('Y-m-d H:i:s');
    }
}
