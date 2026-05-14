<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployerController extends Controller
{
    /**
     * Display the employer dashboard.
     */
    public function dashboard()
    {
        // Fetch only the jobs posted by the logged-in user, and count the applications
        $jobs = Auth::user()->postedJobs()->withCount('applications')->latest()->get();

        return view('employer.dashboard', compact('jobs'));
    }

    
    public function showApplicants(Job $job)
    {
        // SECURITY GATE: Prevent other employers from viewing this job's applicants
        if ($job->user_id !== Auth::id()) {
            abort(403, 'Unauthorized. You do not own this job posting.');
        }

        // Fetch all applications for this job, and load the user data (name, email, resume)
        $applications = $job->applications()->with('user')->latest()->get();

        return view('employer.applicants', compact('job', 'applications'));
    }
    /**
     * Show the form for creating a new job.
     */
    public function createJob()
    {
        return view('employer.create-job');
    }

    /**
     * Store a newly created job in the database.
     */
    public function storeJob(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'salary' => 'nullable|string|max:255',
            'description' => 'required|string',
        ]);

        // Attach the logged-in employer's ID to the job
        $validated['user_id'] = Auth::id();

        Job::create($validated);

        return redirect()->route('employer.dashboard')->with('status', 'Job posted successfully!');
    }
    public function updateApplicationStatus(Request $request, \App\Models\Application $application)
    {
        $request->validate([
            'status' => 'required|string|in:Pending Review,Shortlisted,Interviewing,Hired,Rejected'
        ]);

        $application->update([
            'status' => $request->status
        ]);

        return back()->with('status', 'Applicant moved to ' . $request->status);
    }
}
