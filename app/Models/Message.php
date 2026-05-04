<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    // Khai báo các trường được phép mass assignment
    protected $fillable = [
        'name',
        'email',
        'subject',
        'content',
        'sent_at'
    ];

    // Hoặc dùng guarded = [] nếu muốn cho phép tất cả (không khuyến khích)
    // protected $guarded = [];

    // Cast sent_at thành datetime
    protected $casts = [
        'sent_at' => 'datetime',
    ];
}
