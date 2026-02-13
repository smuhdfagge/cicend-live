<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Partner;
use App\Models\Program;
use App\Models\Testimonial;
use App\Models\CommunityImpact;
use App\Models\Setting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredPrograms = Program::published()->featured()->take(3)->get();
        $latestNews = News::published()->latest('published_at')->take(3)->get();
        $testimonials = Testimonial::published()->featured()->take(6)->get();
        $partners = Partner::published()->ordered()->take(8)->get();
        $impactStats = [
            'beneficiaries' => CommunityImpact::published()->sum('beneficiaries_count'),
            'programs' => Program::published()->count(),
            'communities' => CommunityImpact::published()->distinct('location')->count('location'),
            'volunteers' => Setting::get('total_volunteers', '500+'),
        ];

        return view('public.home', compact(
            'featuredPrograms',
            'latestNews',
            'testimonials',
            'partners',
            'impactStats'
        ));
    }
}
