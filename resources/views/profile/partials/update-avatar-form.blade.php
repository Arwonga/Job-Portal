<section>
    <header>
        <h2 class="text-2xl font-bold text-gray-900">
            Profile Picture
        </h2>
        <p class="mt-2 text-sm text-gray-500">
            Upload an avatar to personalize your account and stand out to employers.
        </p>
    </header>

    <form method="post" action="{{ route('profile.avatar') }}" enctype="multipart/form-data" class="mt-6 flex flex-col sm:flex-row items-center sm:items-start gap-8">
        @csrf
        @method('patch')

        <div class="shrink-0">
            @if(Auth::user()->avatar_path)
                <img class="h-32 w-32 rounded-full object-cover border-4 border-white shadow-xl" src="{{ Storage::url(Auth::user()->avatar_path) }}" alt="{{ Auth::user()->name }}">
            @else
                <div class="h-32 w-32 rounded-full bg-blue-100 border-4 border-white shadow-xl flex items-center justify-center text-blue-600 font-extrabold text-5xl">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
            @endif
        </div>

        <div class="flex-1 w-full text-center sm:text-left space-y-4">
            <div>
                <input type="file" name="avatar" accept="image/jpeg, image/png, image/jpg" required
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-6 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition mx-auto sm:mx-0">
                <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
            </div>

            <div class="flex items-center justify-center sm:justify-start gap-4">
                <button type="submit" class="inline-flex items-center px-6 py-2.5 bg-blue-600 border border-transparent rounded-xl font-bold text-white hover:bg-blue-700 focus:outline-none transition shadow-sm">
                    Save Avatar
                </button>

                @if (session('status') === 'avatar-updated')
                    <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" class="text-sm font-bold text-green-600">
                        Updated!
                    </p>
                @endif
            </div>
        </div>
    </form>
</section>