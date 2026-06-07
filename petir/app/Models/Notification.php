<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'report_id',
        'title',
        'message',
        'is_read'
    ];

    public function report()
    {
        return $this->belongsTo(Report::class);
    }
}