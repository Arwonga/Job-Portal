<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between">
                <div>
                    <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">My Applications</h2>
                    <p class="mt-2 text-lg text-gray-500">Track the status of your sent job applications.</p>
                </div>
                <div class="mt-4 md:mt-0">
                    <a href="{{ route('jobs.index') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-bold rounded-xl shadow-sm text-white bg-blue-600 hover:bg-blue-700 transition">
                        Find More Jobs
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
                @if($applications->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-8 py-5 text-left text-sm font-bold text-gray-500 uppercase tracking-wider">Role & Company</th>
                                    <th scope="col" class="px-8 py-5 text-left text-sm font-bold text-gray-500 uppercase tracking-wider">Applied Date</th>
                                    <th scope="col" class="px-8 py-5 text-left text-sm font-bold text-gray-500 uppercase tracking-wider">Status</th>
                                    <th scope="col" class="px-8 py-5 text-right text-sm font-bold text-gray-500 uppercase tracking-wider">Action</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @foreach($applications as $application)
                                    <tr class="hover:bg-gray-50 transition duration-150">
                                        <td class="px-8 py-6 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-12 w-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 font-bold text-xl">
                                                    {{ substr($application->job->company_name, 0, 1) }}
                                                </div>
                                                <div class="ml-5">
                                                    <div class="text-lg font-bold text-gray-900">{{ $application->job->title }}</div>
                                                    <div class="text-sm font-medium text-blue-600">{{ $application->job->company_name }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $application->created_at->format('M d, Y') }}</div>
                                            <div class="text-sm text-gray-500">{{ $application->created_at->diffForHumans() }}</div>
                                        </td>
                                        <!-- Dynamic ATS Status Badge for Seeker -->
<div class="mt-4">
    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-extrabold tracking-wide
        {{ $application->status === 'Pending Review' ? 'bg-yellow-100 text-yellow-800' : '' }}
        {{ $application->status === 'Shortlisted' ? 'bg-purple-100 text-purple-800' : '' }}
        {{ $application->status === 'Interviewing' ? 'bg-blue-100 text-blue-800' : '' }}
        {{ $application->status === 'Hired' ? 'bg-green-100 text-green-800' : '' }}
        {{ $application->status === 'Rejected' ? 'bg-red-100 text-red-800' : '' }}">
        
        <!-- Smart Icons based on status -->
        @if($application->status === 'Hired')
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        @elseif($application->status === 'Rejected')
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        @else
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        @endif

        {{ $application->status }}
    </span>
</div>
                                        <td class="px-8 py-6 whitespace-nowrap">
                                            @if($application->status === 'Pending Review')
                                                <span class="px-4 py-1.5 inline-flex text-sm leading-5 font-bold rounded-full bg-yellow-100 text-yellow-800">
                                                    {{ $application->status }}
                                                </span>
                                            @elseif($application->status === 'Accepted')
                                                <span class="px-4 py-1.5 inline-flex text-sm leading-5 font-bold rounded-full bg-green-100 text-green-800">
                                                    {{ $application->status }}
                                                </span>
                                            @else
                                                <span class="px-4 py-1.5 inline-flex text-sm leading-5 font-bold rounded-full bg-gray-100 text-gray-800">
                                                    {{ $application->status }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-8 py-6 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="#" class="text-blue-600 hover:text-blue-900 font-bold bg-blue-50 px-4 py-2 rounded-lg transition">View Details</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-24">
                        <div class="mx-auto h-24 w-24 bg-gray-50 rounded-full flex items-center justify-center mb-6">
                            <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-extrabold text-gray-900">No applications yet</h3>
                        <p class="mt-2 text-lg text-gray-500 max-w-sm mx-auto">You haven't applied to any roles. Start browsing our job board to find your next opportunity.</p>
                        <div class="mt-8">
                            <a href="{{ route('jobs.index') }}" class="inline-flex items-center px-8 py-4 border border-transparent text-lg font-bold rounded-xl shadow-sm text-white bg-blue-600 hover:bg-blue-700 transition">
                                Browse Jobs
                            </a>
                        </div>
                    </div>
                @endif
            </div>
            
        </div>
    </div>
</x-app-layout>