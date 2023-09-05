<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    use HasFactory;
    protected $fillable = 
    ['id','resumId' , 'universityName',
    'collageName', 'degree','description',
     'form', 'to', 'upToNow'
    ];

    public function resum(){
        return $this->belongsTo(Resum::class , 'resumId' , 'id');
    }
}
