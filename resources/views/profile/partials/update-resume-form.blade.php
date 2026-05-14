<section>
    <header>
        <h2 class="text-lg font-bold text-gray-900">
            {{ __('Professional Resume') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Upload your latest CV. Employers will view this document when you apply for roles. Only PDF files are accepted (Max 2MB).") }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.resume') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Upload PDF Resume</label>
            <input type="file" name="resume" accept=".pdf" required
                class="block w-full text-sm text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition">
            <x-input-error class="mt-2" :messages="$errors->get('resume')" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="inline-flex items-center px-6 py-3 bg-gray-900 border border-transparent rounded-xl font-bold text-white hover:bg-gray-800 focus:outline-none transition">
                {{ __('Save Resume') }}
            </button>

            @if (session('status') === 'resume-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-sm font-bold text-green-600"
                >{{ __('Uploaded Successfully.') }}</p>
            @endif
        </div>
    </form>

    @if(Auth::user()->resume_path)
        <div class="mt-6 p-4 bg-gray-50 rounded-xl border border-gray-100 flex items-center justify-between">
            <div class="flex items-center">
                <svg class="h-8 w-8 text-red-500 mr-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm-1.25 17.5h-2.5v-10h2.5v10zm4.5 0h-2.5v-10h2.5v10z"/></svg>
                <span class="text-sm font-bold text-gray-900">Current Resume Attached</span>
            </div>
            <a href="{{ Storage::url(Auth::user()->resume_path) }}" target="_blank" class="text-sm font-bold text-blue-600 hover:text-blue-800">
                View File
            </a>
        </div>
    @endif
</section>