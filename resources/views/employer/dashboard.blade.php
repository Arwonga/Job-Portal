<x-app-layout>
    <!-- Header -->
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                {{ __('Employer Dashboard') }}
            </h2>
            
            <!-- Button to post a new job -->
            <a href="{{ route('employer.jobs.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-xl font-bold text-white hover:bg-blue-700 transition shadow-sm text-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Post New Job
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Dashboard Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-3xl p-6 shadow-xl shadow-gray-200/50 border border-gray-100">
                    <div class="text-sm font-medium text-gray-500 mb-1">Active Postings</div>
                    <div class="text-3xl font-extrabold text-gray-900">{{ $jobs->count() }}</div>
                </div>
                <div class="bg-white rounded-3xl p-6 shadow-xl shadow-gray-200/50 border border-gray-100">
                    <div class="text-sm font-medium text-gray-500 mb-1">Total Applicants</div>
                    <div class="text-3xl font-extrabold text-gray-900">{{ $jobs->sum('applications_count') }}</div>
                </div>
            </div>

            <!-- Job Postings List -->
            <div class="bg-white overflow-hidden shadow-xl shadow-gray-200/50 sm:rounded-3xl border border-gray-100">
                <div class="p-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-6">Your Job Postings</h3>

                    @if($jobs->isEmpty())
                        <div class="text-center py-12 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <h3 class="mt-4 text-sm font-bold text-gray-900">No jobs posted yet</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by creating your first job listing to attract talent.</p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach($jobs as $job)
                                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between p-6 bg-white border border-gray-100 rounded-2xl hover:border-blue-300 hover:shadow-md transition-all group">
                                    
                                    <div class="flex-1">
                                        <h4 class="text-xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors">
                                            {{ $job->title }}
                                        </h4>
                                        <div class="mt-2 flex items-center text-sm text-gray-500 gap-4">
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                                {{ $job->location }}
                                            </span>
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                Posted {{ $job->created_at->diffForHumans() }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="mt-4 sm:mt-0 flex items-center gap-6">
                                        <!-- Application Count Badge -->
                                        <div class="flex flex-col items-center">
                                            <span class="text-2xl font-extrabold {{ $job->applications_count > 0 ? 'text-green-600' : 'text-gray-400' }}">
                                                {{ $job->applications_count }}
                                            </span>
                                            <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Applicants</span>
                                        </div>

                                        <!-- View Applicants Button -->
                                        <a href="{{ route('employer.applicants', $job->id) }}" class="px-5 py-2.5 bg-gray-50 text-gray-700 font-bold rounded-xl border border-gray-200 hover:bg-gray-100 hover:text-blue-600 transition">
                                         Review
                                        </a>
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>