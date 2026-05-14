<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('employer.dashboard') }}" class="text-gray-400 hover:text-blue-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                    Applicants for "{{ $job->title }}"
                </h2>
                <p class="text-sm text-gray-500 mt-1">Review and manage candidates for this role.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl shadow-gray-200/50 sm:rounded-3xl border border-gray-100">
                
                @if($applications->isEmpty())
                    <div class="text-center py-16">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <h3 class="mt-4 text-sm font-bold text-gray-900">No applicants yet</h3>
                        <p class="mt-1 text-sm text-gray-500">Check back later! Once job seekers apply, they will appear here.</p>
                    </div>
                @else
                    <ul role="list" class="divide-y divide-gray-100">
                        @foreach($applications as $application)
                            <li class="p-6 hover:bg-gray-50 transition-colors">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-4">
                                        <!-- Avatar -->
                                        @if($application->user->avatar_path)
                                            <img class="h-12 w-12 rounded-full object-cover border border-gray-200 shadow-sm" src="{{ Storage::url($application->user->avatar_path) }}" alt="">
                                        @else
                                            <div class="h-12 w-12 rounded-full bg-blue-100 border border-blue-200 shadow-sm flex items-center justify-center text-blue-600 font-extrabold text-lg">
                                                {{ substr($application->user->name, 0, 1) }}
                                            </div>
                                        @endif

                                        <!-- User Info -->
                                        <div>
                                            <p class="text-lg font-bold text-gray-900">{{ $application->user->name }}</p>
                                            <div class="flex items-center gap-3 text-sm text-gray-500 mt-1">
                                                <span class="flex items-center gap-1">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                                    {{ $application->user->email }}
                                                </span>
                                                <span>•</span>
                                                <span>Applied {{ $application->created_at->diffForHumans() }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Resume Button -->
                                    <!-- ATS Controls & Resume -->
<div class="flex flex-col sm:flex-row items-end sm:items-center gap-4">
    
    <!-- Interactive Status Changer -->
    <form method="POST" action="{{ route('employer.applications.status', $application->id) }}" class="m-0" x-data>
        @csrf
        @method('patch')
        
        <select name="status" @change="$el.form.submit()" 
            class="text-sm font-bold rounded-xl border-gray-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 cursor-pointer pr-8
            {{ $application->status === 'Pending Review' ? 'bg-yellow-50 text-yellow-700' : '' }}
            {{ $application->status === 'Shortlisted' ? 'bg-purple-50 text-purple-700' : '' }}
            {{ $application->status === 'Interviewing' ? 'bg-blue-50 text-blue-700' : '' }}
            {{ $application->status === 'Hired' ? 'bg-green-50 text-green-700' : '' }}
            {{ $application->status === 'Rejected' ? 'bg-red-50 text-red-700' : '' }}">
            <option value="Pending Review" {{ $application->status === 'Pending Review' ? 'selected' : '' }}>Pending Review</option>
            <option value="Shortlisted" {{ $application->status === 'Shortlisted' ? 'selected' : '' }}>Shortlisted</option>
            <option value="Interviewing" {{ $application->status === 'Interviewing' ? 'selected' : '' }}>Interviewing</option>
            <option value="Hired" {{ $application->status === 'Hired' ? 'selected' : '' }}>Hired</option>
            <option value="Rejected" {{ $application->status === 'Rejected' ? 'selected' : '' }}>Rejected</option>
        </select>
    </form>

    <!-- Resume Button -->
    @if($application->user->resume_path)
        <a href="{{ Storage::url($application->user->resume_path) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-white border-2 border-gray-200 rounded-xl font-bold text-gray-700 hover:text-blue-600 hover:border-blue-200 shadow-sm transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            Resume
        </a>
    @else
        <span class="inline-flex items-center px-4 py-2 bg-gray-50 border-2 border-dashed border-gray-200 rounded-xl font-bold text-gray-400 text-sm">
            No Resume
        </span>
    @endif
</div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>