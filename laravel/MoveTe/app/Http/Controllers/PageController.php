<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index(){
        return view("index");
    }

    public function faq(){
        return view("faq");
    }

    public function aboutUs(){
        return view("aboutUs");
    }

    public function contacts(){
        return view("contacts");
    }

    public function healthAdvice(){
        return view("healthAdvice");
    }

    public function regulationsSafety(){
        return view("regulationsSafety");
    }

    public function walkerCode(){
        return view("walkerCode");
    }

    public function cookies(){
        return view("cookies");
    }

    public function accessibilityPolicy(){
        return view("accessibilityPolicy");
    }

    public function events(){
        $events = Event::select('id', 'title')->orderBy('title')->get();
        return view("events", compact('events'));
    }
}
