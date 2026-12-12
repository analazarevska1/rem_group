<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    // The pages below show a "coming next" placeholder.
    // Replace `$this->placeholder('...')` with `return view('pages.<name>')`
    // once the real page exists.

    public function properties()
    {
        return $this->placeholder('properties');
    }

    public function services()
    {
        return $this->placeholder('services');
    }

    public function about()
    {
        return $this->placeholder('about');
    }

    public function contact()
    {
        return $this->placeholder('contact');
    }

    public function invest()
    {
        return $this->placeholder('invest');
    }

    private function placeholder(string $page)
    {
        return view('pages.placeholder', ['page' => $page]);
    }
}
