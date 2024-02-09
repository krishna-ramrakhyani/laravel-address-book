<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = ['first_name', 'last_name', 'birthdate', 'address'];

    function emails()
    {
        return $this->hasMany(Email::class);
    }

    function phones()
    {
        return $this->hasMany(Phone::class);
    }

    function getPrimaryPhone()
    {
        $primary_phone = $this->phones->where('made_primary_at', '!=', null)->pluck('number')[0];
        if($primary_phone)
        {
            return $primary_phone;
        }
        return "Number Not given";
    }

    function getPrimaryEmail()
    {
        $primary_email = $this->emails->where('made_primary_at', '!=', null)->pluck('email_address')[0];

        if($primary_email)
        {
            return $primary_email;
        }
        return "Email Not Given";
    }
}
