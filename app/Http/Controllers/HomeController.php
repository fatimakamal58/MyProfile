<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HomeIntro;
use App\Models\HomeAbout;
use App\Models\Skill;
use App\Models\PortfolioContent;
use App\Models\WorkExperience;
use App\Models\Education;
use App\Models\Service;
use App\Models\Stat;
use App\Models\Contact;

class HomeController extends Controller
{
    Public function index(){
        $data['getIntro'] = HomeIntro::all();
        $data['getAbout'] = HomeAbout::all();
        $data['getSkills'] = Skill::all();
        $data['getPortfolioContent'] = PortfolioContent::all();
        $data['getWorkExperience'] = WorkExperience::all()->sortByDesc('form');
        $data['getEducation'] = Education::all()->sortByDesc('form');
        $data['getService'] = Service::all();
        $data['getStats'] = Stat::all();
        $data['getContact'] = Contact::all();
        return view('index', $data);
    }
}
