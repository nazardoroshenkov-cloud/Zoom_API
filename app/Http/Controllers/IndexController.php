<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class IndexController extends Controller
{
    public function index()
    {
        return Inertia::render('Home', [
            'title' => 'Home page',
        ]);
    }
    public function about()
    {
        return Inertia::render('About', [
            'title' => 'About Page',
        ]);
    }
    public function contact()
    {
        return Inertia::render('Contact', [
            'title' => 'Contact Page',
        ]);
    }

    public function zoom()
    {
        return Inertia::render('Zoom', [
            'title' => 'Zoom Page',
        ]);
    }

    public function createZoom()
    {
        return Inertia::render('CreateZoom', [
            'title' => 'Create zoom page',
        ]);
    }
}
