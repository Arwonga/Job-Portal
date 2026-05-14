<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    
public function index()
    {
        // Fetch applications for the logged-in user, including the related job data
        $applications = Application::with('job')
                                   ->where('user_id', Auth::id())
                                   ->latest()
                                   ->get();

        return view('applications.index', compact('applications'));
    }
    public function store(Request $request, $job_id)
    {
        $existingApplication = Application::where('user_id', Auth::id())
                                          ->where('job_listing_id', $job_id)
                                          ->first();

        if ($existingApplication) {
            return back()->with('message', 'You have already applied for this job.'); 
        }

        Application::create([
            'user_id' => Auth::id(),
            'job_listing_id' => $job_id,
            'status' => 'Pending Review'
        ]);

        return back()->with('message', 'Application submitted successfully!');
    }
}