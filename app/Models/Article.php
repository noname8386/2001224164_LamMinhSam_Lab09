<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    // Cho phép các cột này được ghi khi dùng create() hoặc update()
    protected $fillable = [
        'title',
        'body',
        'tags',
        'image_path',
        'user_id',
    ];
}
