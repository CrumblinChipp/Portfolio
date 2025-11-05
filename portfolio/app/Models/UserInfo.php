<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserInfo extends Model
{
    use HasFactory;

    protected $table = 'user_infos';

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'title',
        'github',
        'status',
        'summary',
        'skills',
        'education',
        'profile_picture',
    ];

    protected $casts = [
        'skills' => 'array',
        'education' => 'array',
        'interests' => 'array',
    ];

    public $timestamps = true;

    // Relationship back to users table
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
