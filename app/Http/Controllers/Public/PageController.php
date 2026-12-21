<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\LearningPath;
use Illuminate\Http\Response;

class PageController extends Controller
{
    public function about()
    {
        return view('public.about');
    }

    public function privacy()
    {
        return view('public.pages.privacy');
    }

    public function terms()
    {
        return view('public.pages.terms');
    }

    public function refund()
    {
        return view('public.pages.refund');
    }

    public function learningPaths()
    {
        $paths = LearningPath::where('is_published', true)->latest()->paginate(9);
        return view('public.learning-paths', compact('paths'));
    }

    public function sitemap()
    {
        $courses = Course::where('is_published', true)->select('slug', 'updated_at')->get();
        $xml = view('public.sitemap', compact('courses'))->render();
        return response($xml, 200)->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        $content = "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /dashboard\nSitemap: ".url('/sitemap.xml')."\n";
        return response($content, 200)->header('Content-Type', 'text/plain');
    }
}