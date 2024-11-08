<x-frontend-default>
    @if ($posts->isEmpty() && $categories->isEmpty())
        <div class="flex items-center justify-center w-full h-52">
            <p class="text-xl text-gray-500">कुनै नतिजा फेला परेन।</p>
        </div>
    @else
        <div class="container pt-3 lg:pt-5">
            <div>
                {{-- categories  --}}
                @if ($categories->isNotEmpty())
                    <section class="mb-5">
                        <h1 class="pl-5 text-2xl font-bold text-black">वर्गहरू</h1>
                        <img class="w-32" src="/storage/redline.png" alt="वर्ग विभाजक">

                        @foreach ($categories as $category)
                            <div class="pt-3 pl-3">
                                <a href="{{ route('categoryShow', $category->slug) }}"
                                    class="px-5 py-2 text-xl font-medium text-gray-700 bg-white border border-gray-300 rounded-3xl hover:bg-[#f93d01] hover:text-white">
                                    {{ $category->nep_title }}
                                </a>
                            </div>
                        @endforeach
                    </section>
                @else
                    <p class="text-center text-gray-500">कुनै वर्गहरू फेला परेनन्।</p>
                @endif

                {{-- posts --}}
                @if ($posts->isNotEmpty())
                    <section>
                        <h1 class="pl-5 text-2xl font-bold text-black">समाचारहरू</h1>
                        <img class="w-32" src="/storage/redline.png" alt="समाचार विभाजक">

                        <div class="grid grid-cols-1 gap-4 pt-5 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($posts->take(9) as $post)
                                <a href="{{ route('postShow', $post->id) }}"
                                    class="overflow-hidden bg-white rounded-lg shadow-md">
                                    <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}"
                                        class="object-cover w-full h-48">

                                    <div class="p-4">
                                        <h2 class="mb-2 text-lg font-semibold">{{ $post->title }}</h2>
                                        <p class="mb-4 text-sm text-gray-500 default-text">{!! Str::limit($post->description, 50) !!}</p>
                                        <div class="flex items-center text-sm text-gray-400">
                                            <i class="mr-2 far fa-calendar-alt"></i> {{ nepalidate($post->created_at) }}
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @else
                    <p class="text-center text-gray-500">कुनै समाचारहरू फेला परेनन्।</p>
                @endif
            </div>
        </div>
    @endif
</x-frontend-default>
