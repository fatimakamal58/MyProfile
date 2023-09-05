<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkExperience extends Model
{
    use HasFactory;
    protected $fillable = ['id','resumId' , 'companyName'
    ,'jobTitle', 'description', 'form', 'to', 'upToNow'
    ];
    protected $appends = [
        'formatted_form',
    ];
    public function getFormattedAttributes()
    {
        return $this->form->format('app.date_format');
    }
    public function resum(){
        return $this->belongsTo(Resum::class , 'resumId' , 'id');
    }
}
