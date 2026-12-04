<?php

namespace App\Http\Controllers;

use App\Models\News;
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

    public function news(){
        $featuredNews = News::latest('created_at')->latest('id')->first();

        $newsQuery = News::latest('created_at')->latest('id');
        if ($featuredNews) {
            $newsQuery->where('id', '!=', $featuredNews->id);
        }

        $news = $newsQuery->paginate(6);
        return view("news", compact("featuredNews", "news"));
    }
}
