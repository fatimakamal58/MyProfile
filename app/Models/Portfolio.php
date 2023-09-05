<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PortfolioContent;

class Portfolio extends Model
{
    use HasFactory;
    protected $fillable = ['portfolioName' , 'portfolioIntro'];

    public function portfolioContent(){
        return $this->hasMany(PortfolioContent::class , 'portfolioId' , 'id');
    }
}
