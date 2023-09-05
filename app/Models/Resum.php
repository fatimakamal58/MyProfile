<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resum extends Model
{
    use HasFactory;
    protected $fillable = ['id','title' , 'intro'];

    public function workExperience(){
        return $this->hasMany(WorkExperience::class , 'resumId' , 'id');
    }
    public function education(){
        return $this->hasMany(Education::class , 'resumId' , 'id');
    }
}
