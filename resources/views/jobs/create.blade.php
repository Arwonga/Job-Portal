<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-12 flex flex-col justify-center sm:px-6 lg:px-8">
        
        <div class="sm:mx-auto sm:w-full sm:max-w-2xl text-center mb-8">
            <h2 class="text-3xl font-extrabold text-gray-900">
                Post a New Opening
            </h2>
            <p class="mt-2 text-lg text-gray-600">
                Provide the details below to attract top talent to your team.
            </p>
        </div>

        <div class="sm:mx-auto sm:w-full sm:max-w-3xl">
            <div class="bg-white py-10 px-6 shadow-2xl sm:rounded-3xl sm:px-12 border border-gray-100">
                <form action="{{ route('jobs.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-700">Job Title</label>
                        <input type="text" name="title" id="title" placeholder="e.g., Senior Software Engineer" required 
                            class="mt-2 block w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 py-3 px-4 transition">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="company_name" class="block text-sm font-semibold text-gray-700">Company Name</label>
                            <input type="text" name="company_name" id="company_name" placeholder="e.g., Safaricom" required 
                                class="mt-2 block w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 py-3 px-4 transition">
                        </div>
                        <div>
                            <label for="location" class="block text-sm font-semibold text-gray-700">Location</label>
                            <input type="text" name="location" id="location" placeholder="e.g., Nairobi, Kenya" required 
                                class="mt-2 block w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 py-3 px-4 transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="salary" class="block text-sm font-semibold text-gray-700">Salary (Optional)</label>
                            <input type="text" name="salary" id="salary" placeholder="e.g., Ksh 150,000 - 200,000" 
                                class="mt-2 block w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 py-3 px-4 transition">
                        </div>
                        <div>
                            <label for="type" class="block text-sm font-semibold text-gray-700">Job Type</label>
                            <select name="type" id="type" 
                                class="mt-2 block w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 py-3 px-4 transition bg-white">
                                <option value="Full-time">Full-time</option>
                                <option value="Part-time">Part-time</option>
                                <option value="Contract">Contract</option>
                                <option value="Remote">Remote</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-semibold text-gray-700">Job Description</label>
                        <textarea name="description" id="description" rows="6" placeholder="Describe the role, responsibilities, and requirements..." required 
                            class="mt-2 block w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 py-3 px-4 transition"></textarea>
                    </div>

                    <div class="pt-4">
                        <button type="submit" 
                            class="w-full flex justify-center py-4 px-4 border border-transparent rounded-xl shadow-sm text-lg font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                            Post Job Opening
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>