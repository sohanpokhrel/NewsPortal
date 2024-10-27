<x-frontend-default>
    {{-- <div class="container py-4">
        @foreach ($posts as $post)
            <a href=""
                class="block mb-6 overflow-hidden transition-shadow duration-300 bg-white shadow-md rounded-xl md:max-w-2xl hover:shadow-2xl">
                <div class="md:flex">
                    <div class="md:flex-shrink-0">
                        <img class="object-cover w-full h-48 md:w-48" src="{{ Storage::url($post->image) }}"
                            alt="{{ $post->title }}">
                    </div>
                    <div class="p-4">
                        <h2 class="text-xl font-bold text-gray-800">
                            {{ $post->title }}
                        </h2>
                        <p class="mt-2 text-sm text-gray-500">
                        <div class="pt-3 default-text">
                            @php
                                $description = $post->description;

                                preg_match_all('/(?:<[^>]+>|[^<>\s]+)/', $description, $matches);
                                $words = $matches[0];

                                $truncated = '';
                                for ($i = 0; $i < min(16, count($words)); $i++) {
                                    $truncated .= ($i > 0 ? ' ' : '') . $words[$i];
                                }

                                $finalOutput = count($words) > 16 ? $truncated . '...' : $description;
                            @endphp

                            <p>{!! $finalOutput !!}</p>
                        </div>
                        </p>

                        <div class="flex gap-4">
                            <div class="flex items-center mt-4 text-sm text-gray-500">
                                <i class="fa-solid fa-calendar-days"></i>
                                <span class="ml-2">{{ nepalidate($post->created_at) }} पटक पढिएको</span>
                            </div>
                            <div class="flex items-center mt-4 text-sm text-gray-500">
                                <i class="fa-brands fa-readme"></i>

                                @php
                                    // Array for English and Nepali numbers
                                    $englishNumbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
                                    $nepaliNumbers = ['०', '१', '२', '३', '४', '५', '६', '७', '८', '९'];

                                    // Convert the view count to Nepali numbers
                                    $nepaliViews = str_replace($englishNumbers, $nepaliNumbers, $post->views);
                                @endphp

                                <span class="ml-2">{{ $nepaliViews }} पटक पढिएको</span>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        @endforeach
    </div> --}}



    <div class="container py-4">
        <div class="lg:gap-4 lg:flex">
            <div>
                @foreach ($posts as $post)
                    <a href=""
                        class="block mb-5 overflow-hidden transition-shadow duration-300 bg-white shadow-md md:mb-3 lg:mb-2 rounded-xl md:max-w-3xl hover:shadow-xl">
                        <div class="md:flex">
                            <div class="md:flex-shrink-0">
                                <img class="object-cover w-full h-56 md:w-56" src="{{ Storage::url($post->image) }}"
                                    alt="{{ $post->title }}">
                            </div>
                            <div class="p-6">
                                <h2 class="text-2xl font-bold text-gray-800">
                                    {{ $post->title }}
                                </h2>
                                <p class="mt-2 text-sm text-gray-500">
                                <div class="pt-3 text-gray-500 text-md default-text">
                                    @php
                                        $description = $post->description;

                                        preg_match_all('/(?:<[^>]+>|[^<>\s]+)/', $description, $matches);
                                        $words = $matches[0];

                                        $truncated = '';
                                        for ($i = 0; $i < min(20, count($words)); $i++) {
                                            $truncated .= ($i > 0 ? ' ' : '') . $words[$i];
                                        }

                                        $finalOutput = count($words) > 20 ? $truncated . '...' : $description;
                                    @endphp

                                    <p>{!! $finalOutput !!}</p>
                                </div>
                                </p>

                                <div class="flex gap-4">
                                    <div class="flex items-center mt-4 text-sm text-gray-500">
                                        <i class="fa-solid fa-calendar-days"></i>
                                        <span class="ml-2">{{ nepalidate($post->created_at) }} पटक पढिएको</span>
                                    </div>
                                    <div class="flex items-center mt-4 text-sm text-gray-500">
                                        <i class="fa-brands fa-readme"></i>

                                        @php
                                            $englishNumbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
                                            $nepaliNumbers = ['०', '१', '२', '३', '४', '५', '६', '७', '८', '९'];

                                            $nepaliViews = str_replace($englishNumbers, $nepaliNumbers, $post->views);
                                        @endphp

                                        <span class="ml-2">{{ $nepaliViews }} पटक पढिएको</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
            <div>
                @foreach ($FixedAds->take(6) as $ads)
                    @if ($ads->status == 'Active')
                        <a target="_blank" href="{{ $ads->link ?? '' }}">
                            <img class="h-[400px] w-full py-3" src="{{ Storage::url($ads->image) }}" alt="Ads">
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

















    {{-- Pagination --}}
    <div class="flex justify-center mt-4">
        <div class="inline-flex items-center space-x-4">
            <style>
                .pagination-links a:hover {
                    background-color: #f93d01;
                    color: white;
                }
            </style>
            <div class="pagination-links">
                {{ $posts->links('pagination::tailwind') }}
            </div>
        </div>
    </div>

</x-frontend-default>
