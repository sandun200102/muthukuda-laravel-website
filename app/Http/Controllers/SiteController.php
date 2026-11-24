<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return $this->page('home', 'Kandy, Sri Lanka', 'hero');
    }

    public function about(): View
    {
        return $this->page('about', 'About Us', 'about');
    }

    public function services(): View
    {
        return $this->page('services', 'Our Services', 'services');
    }

    public function projects(): View
    {
        return $this->page('projects', 'Our Projects', 'projects');
    }

    public function contact(): View
    {
        return $this->page('contact', 'Contact Us', 'contact');
    }

    private function page(string $page, string $title, string $image): View
    {
        $content = json_decode(
            file_get_contents(resource_path('content/site.json')),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        return view('site', compact('page', 'title', 'image', 'content'));
    }
}
