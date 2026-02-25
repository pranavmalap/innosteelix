<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QueryForm extends Model
{
    use HasFactory;

    protected $table = 'query_forms';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'subject',
        'message',
        'file_path',
        'submitted_at',
    ];

    public $timestamps = false;
    const CREATED_AT = 'submitted_at';
} 