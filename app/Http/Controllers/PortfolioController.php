<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Contact;
use App\Models\Achievement;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->get();
        $contacts = Contact::latest()->get();
        $achievements = Achievement::latest()->get();

        return view('frontend.pages.hero', compact('projects', 'contacts', 'achievements'));
    }
}
