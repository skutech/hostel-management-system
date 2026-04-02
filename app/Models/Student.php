<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Student extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'matric_no',
        'name',
        'gender',
        'department',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function application()
    {
        return $this->hasOne(Application::class);
    }

    public function allocation()
    {
        return $this->hasOne(Allocation::class);
    }
}
