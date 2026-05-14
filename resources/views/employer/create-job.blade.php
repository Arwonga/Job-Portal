<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('employer.dashboard') }}" class="text-gray-400 hover:text-blue-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                    Post a New Job
                </h2>
                <p class="text-sm text-gray-500 mt-1">Fill out the details below to attract top talent.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl shadow-gray-200/50 sm:rounded-3xl border border-gray-100 p-8">
                
                <form method="POST" action="{{ route('employer.jobs.store') }}" class="space-y-6">
                    @csrf

                    <!-- Job Title -->
                    <div>
                        <x-input-label for="title" value="Job Title" />
                        <x-text-input id="title" class="block mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500" type="text" name="title" :value="old('title')" required autofocus placeholder="e.g. Senior Software Engineer" />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Company Name -->
                        <div>
                            <x-input-label for="company_name" value="Company Name" />
                            <x-text-input id="company_name" class="block mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500" type="text" name="company_name" :value="old('company_name')" required placeholder="e.g. TechCorp Inc." />
                            <x-input-error :messages="$errors->get('company_name')" class="mt-2" />
                        </div>

                        <!-- Location -->
                        <div>
                            <x-input-label for="location" value="Location" />
                            <x-text-input id="location" class="block mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500" type="text" name="location" :value="old('location')" required placeholder="e.g. Nairobi, Remote" />
                            <x-input-error :messages="$errors->get('location')" class="mt-2" />
                        </div>
                    </div>

                    <!-- Salary -->
                    <div>
                        <x-input-label for="salary" value="Salary Range (Optional)" />
                        <x-text-input id="salary" class="block mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500" type="text" name="salary" :value="old('salary')" placeholder="e.g. Ksh 150,000 - 200,000 / month" />
                        <x-input-error :messages="$errors->get('salary')" class="mt-2" />
                    </div>

                    <!-- Description -->
                    <div>
                        <x-input-label for="description" value="Job Description" />
                        <textarea id="description" name="description" rows="6" required class="block mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm" placeholder="Describe the role, responsibilities, and requirements...">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <button type="submit" class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-xl font-bold text-white hover:bg-blue-700 focus:outline-none transition shadow-sm">
                            Publish Job Posting
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>