<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'User_ID';
    protected $fillable = [
        'Contact_Number',
        'Full_Name',
        'Age',
        'Address',
        'User_Type',
        'Password',
        'Date_Of_Birth',
        'Sex'
    ];

    protected $hidden = [
        'Password',
    ];

    public function infants()
    {
        return $this->hasMany(Infant::class, 'User_ID', 'User_ID');
    }
}
