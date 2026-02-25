<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactForm extends Model
{
    use HasFactory;

    protected $table = 'contact_form';

    protected $fillable = [
        'name',
        'mobile',
        'email',
        'service',
        'message',
    ];

    public $timestamps = true;
    const CREATED_AT = 'submitted_at';
    const UPDATED_AT = null; // No 'updated_at' column in the table
} 