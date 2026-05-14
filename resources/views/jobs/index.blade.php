<x-app-layout>
    <div class="bg-blue-600 pb-24 pt-16 sm:pt-20 lg:pb-32 lg:pt-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl">
                Find your next opportunity
            </h1>
            <p class="mt-4 max-w-2xl mx-auto text-xl text-blue-100">
                Search thousands of jobs from top-tier companies.
            </p>

            <div class="mt-10 max-w-3xl mx-auto sm:flex sm:justify-center gap-4">
                <div class="relative flex-1 rounded-xl shadow-lg sm:max-w-xl">
                    <input type="text" placeholder="Job title, keyword, or company" 
                        class="block w-full rounded-xl border-0 py-4 pl-5 pr-12 text-gray-900 ring-1 ring-inset ring-transparent placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-white sm:text-lg">
                </div>
                <div class="mt-4 sm:mt-0">
                    <button type="submit" 
                        class="flex w-full items-center justify-center rounded-xl bg-gray-900 px-8 py-4 text-lg font-bold text-white shadow-lg hover:bg-gray-800 transition duration-200">
                        Search Jobs
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="relative -mt-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-24">
        <div class="grid grid-cols-1 gap-6">
            @forelse($jobs as $job)
                <div class="bg-white rounded-3xl p-8 shadow-xl shadow-gray-200/50 border border-gray-100 hover:border-blue-500 hover:shadow-2xl transition-all duration-300 group">
                    <div class="flex flex-col md:flex-row md:items-center justify-between">
                        <div class="flex items-start">
                            <div class="h-16 w-16 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 font-extrabold text-3xl group-hover:bg-blue-600 group-hover:text-white transition duration-300">
                                {{ substr($job->company_name, 0, 1) }}
                            </div>
                            <div class="ml-6">
                                <h2 class="text-2xl font-bold text-gray-900 group-hover:text-blue-600 transition">{{ $job->title }}</h2>
                                <p class="text-lg text-blue-600 font-semibold mt-1">{{ $job->company_name }}</p>
                                
                                <div class="flex flex-wrap items-center mt-4 text-sm gap-3">
                                    <span class="flex items-center text-gray-600 bg-gray-50 px-3 py-1.5 rounded-lg font-medium">
                                        {{ $job->location }}
                                    </span>
                                    <span class="flex items-center text-gray-600 bg-gray-50 px-3 py-1.5 rounded-lg font-medium">
                                        {{ $job->type }}
                                    </span>
                                    @if($job->salary)
                                        <span class="font-bold text-green-700 bg-green-50 px-3 py-1.5 rounded-lg">
                                            {{ $job->salary }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-6 md:mt-0 flex shrink-0">
                            <form action="{{ route('jobs.index') }}" method="GET" class="mt-8 flex flex-col sm:flex-row gap-4 max-w-3xl mx-auto">
    
    <div class="flex-1 relative">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        </div>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Job title, keyword, or company..." class="w-full pl-10 pr-4 py-3 rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition">
    </div>

    <div class="flex-1 relative">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        </div>
        <input type="text" name="location" value="{{ request('location') }}" placeholder="City, state, or remote..." class="w-full pl-10 pr-4 py-3 rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition">
    </div>

    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3 bg-blue-600 border border-transparent rounded-xl font-bold text-white hover:bg-blue-700 transition shadow-sm">
        Search
    </button>

</form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-24 bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100">
                    <h3 class="text-2xl font-extrabold text-gray-900">No openings right now</h3>
                    <p class="mt-2 text-lg text-gray-500 max-w-sm mx-auto">We're constantly adding new positions to our network. Be sure to check back soon.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>