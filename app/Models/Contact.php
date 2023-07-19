<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = ['first_name', 'last_name', 'birthdate', 'telephone', 'email', 'address'];

    function emails()
    {
        return $this->hasMany(Email::class);
    }

    function primaryEmail()
    {
        return $this->hasOne(Email::class, 'id', 'primary_email_id');
    }

}
