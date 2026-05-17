<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Home / Landing Page
     */
    public function home()
    {
        return view('pages.home');
    }

    /**
     * About Me Page (includes Skills, Education, Experience)
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * Experience / Organization Timeline
     */
    public function experience()
    {
        return view('pages.experience');
    }

    /**
     * Projects Index Page - displays all projects from database
     */
    public function projects()
    {
        $projects = Project::latest()->get();
        return view('pages.projects.index', compact('projects'));
    }

    /**
     * Project Detail Page - uses Route Model Binding via slug
     */
    public function projectDetail(Project $project)
    {
        return view('pages.projects.show', compact('project'));
    }

    /**
     * Contact Page
     */
    public function contact()
    {
        return view('pages.contact');
    }
}
