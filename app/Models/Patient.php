<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    // Tell Laravel the Primary Key is 'patient_id' and it's a string
    protected $primaryKey = 'patient_id'; 
    public $incrementing = false; 
    protected $keyType = 'string';

    protected $fillable = [
        'patient_id', 
        'first_name', 
        'middle_name', 
        'last_name', 
        'birthday', 
        'age', 
        'gender', 
        'service', 
        'address'
    ];
}