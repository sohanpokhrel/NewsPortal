<x-frontend-default>
    <div class="container pt-3 lg:grid lg:gap-8 lg:grid-cols-3">

        <div class="col-span-2">
            {{-- Header --}}
            <div class="gap-5 lg:flex">
                <div class="flex">
                    <div>
                        <img class="w-[50px]" src="{{ Storage::url($portal->image) }}" alt="">
                    </div>
                    <h1 class="text-gray-800 default-text">{{ $portal->name }}</h1>
                </div>
                <div class="flex gap-1">
                    <div class="flex gap-1">
                        <i class="pt-1 fa-solid fa-calendar-days"></i>
                        <h1 class="text-gray-800 default-text">प्रकाशित मितिः {{ nepalidate($post->created_at) }}</h1>
                    </div>
                    <div class="w-0.5 h-6 mx-2 bg-gray-800"></div>
                    <div>
                        <div class="flex gap-1">
                            <i class="pt-1 fa-brands fa-readme"></i>

                            @php
                                $englishNumbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
                                $nepaliNumbers = ['०', '१', '२', '३', '४', '५', '६', '७', '८', '९'];

                                $nepaliViews = str_replace($englishNumbers, $nepaliNumbers, $post->views);
                            @endphp

                            <h1>{{ $nepaliViews }} पटक पढिएको</h1>
                        </div>
                    </div>
                </div>
            </div>


            <div class="pt-5">
                <div>
                    <h1 class="text-2xl font-bold default-text">{{ $post->title }}</h1>
                    <img class="py-3 object-cover h-[420px] w-full" src="{{ Storage::url($post->image) }}"
                        alt="News">

                    @php
                        $randomAds = $SectionAds->random(rand(1, $SectionAds->count()));
                    @endphp
                    @foreach ($randomAds->take(1) as $ads)
                        @if ($ads->status == 'Active')
                            <a href="{{ $ads->link }}" target="_blank">
                                <img class="py-2 h-[200px]" src="{{ Storage::url($ads->image) }}" alt="Ad">
                            </a>
                        @endif
                    @endforeach

                    <h1 class="text-gray-600 default-text">{!! $post->description !!}</h1>
                </div>

                <div class="pt-8">
                    <h1 class="pl-5 text-2xl font-bold text-black">सम्बन्धित खबर</h1>
                    <img class="w-32" src="/storage/redline.png" alt="l">

                    <div class="grid grid-cols-1 gap-4 pt-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($randomNews as $post)
                            <a href="{{ route('postShow', $post->id) }}"
                                class="overflow-hidden bg-white rounded-lg shadow-md">
                                <img class="object-cover w-full h-48" src="{{ Storage::url($post->image) }}"
                                    alt="{{ $post->title }}">
                                <div class="p-4">
                                    <h2 class="mb-2 text-lg font-semibold">{{ $post->title }}</h2>
                                    <p class="mb-4 text-sm text-gray-500 default-text">{!! Str::limit($post->description, 50) !!}</p>
                                    <div class="flex items-center text-sm text-gray-400">
                                        <i class="mr-2 far fa-calendar-alt"></i>
                                        {{ nepalidate($post->created_at) }}
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>



        {{-- ads --}}
        <div class="col-span-1 pt-16">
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
</x-frontend-default>
