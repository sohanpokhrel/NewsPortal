<x-frontend-default>
    <section>
        <div class="container pt-4 pb-5 lg:flex lg:gap-5">
            <div>
                <a href="{{ route('postShow', $mainImage->id ?? 'Null') }}">
                    <img class="lg:h-[370px] object-cover rounded-xl lg:w-[900px]"
                        src="{{ Storage::url($mainImage->image ?? 'Null') }}" alt="Hero Image">
                    <h1 class="pt-2 text-xl font-semibold lg:text-2xl lg:pt-1">{{ $mainImage->title ?? 'Null' }}</h1>

                    {{-- Ads  --}}
                    @php
                        $trendingCategory = $AllCategories->where('slug', 'trending')->first();
                        $ad = $SectionAds->where('category_id', $trendingCategory->id ?? null)->first();
                    @endphp

                    @if ($ad && $ad->status == 'Active')
                        <a href="{{ $ad->link }}" target="_blank">
                            <img class="py-5" src="{{ Storage::url($ad->image) }}" alt="Trending Ad">
                        </a>
                    @endif


                    <div class="pt-3 default-text">
                        @php
                            $description = $mainImage->description ?? 'Null';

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


                </a>

                <div class="pt-5">
                    <div class="space-y-1 lg:space-y-0 lg:gap-4 lg:grid-cols-2 lg:grid">
                        @foreach ($newses->slice(7, 4) as $post)
                            <a href="{{ route('postShow', $post->id ?? 'Null') }}"
                                class="flex gap-1 pt-2 lg:gap-2 lg:pt-5 hover:shadow-xl">
                                <img class="w-[130px] h-[100px] rounded-s-lg"
                                    src="{{ Storage::url($post->image ?? 'Null') }}" alt="Image">
                                <div>
                                    <h1 class="text-lg font-bold default-text">{{ $post->title ?? 'Null' }}</h1>
                                    <div class="flex gap-2 pt-3">
                                        <i class="fa-solid fa-calendar-days"></i>
                                        <h3 class="text-xs font-semibold default-text">
                                            {{ nepalidate($post->created_at ?? 'Null') }}</h3>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>

                </div>
            </div>

            <div>
                <div class="py-4 lg:py-0">
                    <div class="flex items-center h-11 pr-[300px] bg-[#e9e9e9]">
                        <div class="w-1 h-full mr-2 bg-black"></div>
                        <h1 class="text-lg font-bold text-black">ट्रेन्डिङ</h1>
                    </div>
                </div>

                <div class="space-y-1 lg:space-y-0 ">
                    @foreach ($newses->slice(1, 6) as $post)
                        <a href="{{ route('postShow', $post->id ?? 'Null') }}"
                            class="flex gap-1 pt-2 lg:gap-2 lg:pt-5 hover:shadow-xl">
                            <img class="w-[150px] h-[100px] rounded-s-lg"
                                src="{{ Storage::url($post->image ?? 'Null') }}" alt="Image">
                            <div>
                                <h1 class="font-bold default-text">{{ $post->title ?? 'Null' }}</h1>
                                <div class="flex gap-2 pt-3">
                                    <i class="fa-solid fa-calendar-days"></i>
                                    <h3 class="text-sm font-semibold default-text">
                                        {{ nepalidate($post->created_at ?? 'Null') }}</h3>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </Section>

    <section>
        <div class="container pt-2">

            @foreach ($AllCategories as $category)
                @if ($category->slug !== 'trending' && $category->posts->isNotEmpty())
                    <div>
                        <div class="py-3">

                            <h1 class="pl-5 text-2xl font-bold text-black">{{ $category->nep_title }}</h1>
                            <img class="w-32" src="/storage/redline.png" alt="l">
                        </div>


                        @foreach ($SectionAds as $ad)
                            @if ($ad->category_id == $category->id && $ad->status == 'Active')
                                <a href="{{ $ad->link }}" target="_blank">
                                    <img class="w-full rounded-lg pb-3 py-3 h-[200px] object-cover"
                                        src="{{ Storage::url($ad->image) }}" alt="{{ $ad->title }}">
                                </a>
                            @endif
                        @endforeach

                        <div class="space-y-5 lg:gap-3 lg:grid-cols-3 lg:grid">
                            <div>
                                @foreach ($category->posts->sortByDesc('id')->slice(0, 1) as $post)
                                    <a href="{{ route('postShow', $post->id) }}" class="space-y-1">
                                        <img class="h-[230px] w-[370px]" src="{{ Storage::url($post->image) }}"
                                            alt="Image">
                                        <h1 class="text-lg font-bold main">{{ $post->title }}</h1>
                                    </a>
                                @endforeach
                                @foreach ($category->posts->sortByDesc('id')->slice(1, 2) as $post)
                                    <a href="{{ route('postShow', $post->id) }}"
                                        class="flex gap-1 pt-2 lg:gap-2 lg:pt-5 hover:shadow-xl">
                                        <img class="w-[150px] h-[100px] rounded-s-lg"
                                            src="{{ Storage::url($post->image) }}" alt="Image">
                                        <div>
                                            <h1 class="font-bold default-text">{{ $post->title }}</h1>
                                            <div class="flex gap-2 pt-3">
                                                <i class="fa-solid fa-calendar-days"></i>
                                                <h3 class="text-sm font-semibold default-text">
                                                    {{ nepalidate($post->created_at) }}</h3>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                            <div>
                                @foreach ($category->posts->sortByDesc('id')->slice(3, 4) as $post)
                                    <a href="{{ route('postShow', $post->id ?? 'Null') }}"
                                        class="flex gap-1 pt-2 lg:gap-2 lg:pt-5 hover:shadow-xl">
                                        <img class="w-[150px] h-[100px] rounded-s-lg"
                                            src="{{ Storage::url($post->image ?? 'Null') }}" alt="Image">
                                        <div>
                                            <h1 class="font-bold default-text">{{ $post->title ?? 'Null' }}</h1>
                                            <div class="flex gap-2 pt-3">
                                                <i class="fa-solid fa-calendar-days"></i>
                                                <h3 class="text-sm font-semibold default-text">
                                                    {{ nepalidate($post->created_at) ?? 'Null' }}</h3>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                            <div>
                                @foreach ($category->posts->sortByDesc('id')->slice(7, 4) as $post)
                                    <a href="{{ route('postShow', $post->id ?? 'Null') }}"
                                        class="flex gap-1 pt-2 lg:gap-2 lg:pt-5 hover:shadow-xl">
                                        <img class="w-[150px] h-[100px] rounded-s-lg"
                                            src="{{ Storage::url($post->image ?? 'Null') }}" alt="Image">
                                        <div>
                                            <h1 class="font-bold default-text">{{ $post->title ?? 'Null' }}</h1>
                                            <div class="flex gap-2 pt-3">
                                                <i class="fa-solid fa-calendar-days"></i>
                                                <h3 class="text-sm font-semibold default-text">
                                                    {{ nepalidate($post->created_at ?? 'Null') }}</h3>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach

        </div>
    </section>
</x-frontend-default>
