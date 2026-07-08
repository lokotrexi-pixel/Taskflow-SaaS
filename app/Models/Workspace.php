<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workspace extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'description',
        'is_premium',
    ];


    protected function casts(): array
    {
        return [
            'is_premium' => 'boolean',
        ];
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}