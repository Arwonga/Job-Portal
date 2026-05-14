<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    public function index(Request $request)
    {
        // Start building the database query
        $query = Job::query();

        // 1. Filter by Keyword (Job Title or Company Name)
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', '%' . $searchTerm . '%')
                  ->orWhere('company_name', 'like', '%' . $searchTerm . '%');
            });
        }

        // 2. Filter by Location
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        // Fetch the filtered jobs (newest first)
        $jobs = $query->latest()->get();

        return view('jobs.index', compact('jobs'));
    }

    public function create()
    {
        return view('jobs.create');
    }

    public function store(Request $request)
    {
        $formFields = $request->validate([
            'title' => 'required',
            'company_name' => 'required',
            'location' => 'required',
            'salary' => 'nullable',
            'type' => 'required',
            'description' => 'required'
        ]);

        $formFields['user_id'] = Auth::id();

        Job::create($formFields);

        return redirect('/jobs')->with('message', 'Job posted successfully!');
    }
}
