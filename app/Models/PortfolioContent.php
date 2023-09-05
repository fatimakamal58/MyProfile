<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Portfolio;

class PortfolioContent extends Model
{
    use HasFactory;
    protected $fillable =
     ['id',
     'portfolioId' ,
     'titel' , 
     'type',
     'portfolioImage' , 
     'description',
     'link'];

    public function portfolio(){
        return $this->belongsTo(Portfolio::class , 'portfolioId' , 'id');
    }
}
