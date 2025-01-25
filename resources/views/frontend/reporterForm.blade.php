<x-frontend-default>
    <div class="min-h-screen bg-gray-100">
        <div class="p-6">
            <h1 class="text-3xl font-bold">Page Content</h1>
            <p class="mt-4">This is your main page content. Scroll to see the floating button in the bottom right corner.</p>
    
            <form method="POST" action="{{ route('sendEmail') }}" class="grid grid-cols-1 gap-6 p-6 mt-8 bg-white rounded-lg shadow-md md:grid-cols-2">
                @csrf
                
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Name <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-[#f93d01] focus:border-[#f93d01] sm:text-sm" placeholder="Enter your name">
                </div>
                <div>
                    <label for="company_name" class="block text-sm font-medium text-gray-700">Company Name <span class="text-red-500">*</span></label>
                    <input type="text" id="company_name" name="company_name" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-[#f93d01] focus:border-[#f93d01] sm:text-sm" placeholder="Enter your company name">
                </div>
                <div>
                    <label for="location" class="block text-sm font-medium text-gray-700">Location <span class="text-red-500">*</span></label>
                    <input type="text" id="location" name="location" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-[#f93d01] focus:border-[#f93d01] sm:text-sm" placeholder="Enter your location">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700">Phone <span class="text-red-500">*</span></label>
                    <input type="tel" id="phone" name="phone" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-[#f93d01] focus:border-[#f93d01] sm:text-sm" placeholder="Enter your phone number">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email <span class="text-red-500">*</span></label>
                    <input type="email" id="email" name="email" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-[#f93d01] focus:border-[#f93d01] sm:text-sm" placeholder="Enter your email">
                </div>
                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700">What do you want your reports to focus on? <span class="text-red-500">*</span></label>
                    <textarea id="description" name="description" required rows="4" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-[#f93d01] focus:border-[#f93d01] sm:text-sm" placeholder="Enter a brief description"></textarea>
                </div>
                <div class="md:col-span-2">
                    <button type="submit" class="w-full bg-[#f93d01] text-white py-2 px-4 rounded-md hover:bg-[#e23601] focus:outline-none focus:ring-2 focus:ring-[#f93d01] focus:ring-offset-2">Submit</button>
                </div>
            </form>
        </div>
    </div>    
</x-frontend-default>