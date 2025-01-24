<nav class="sticky top-0 z-50 bg-white">
    <div class="container flex items-center justify-between pt-1 pb-2 md:pb-3">
        <div class="flex items-center">
            <div>
                <a href="{{ route('home') }}" class="flex items-center">
                    <img class="w-28 md:w-32 lg:w-32" src="{{ Storage::url($portal->image ?? "Null" ) }}" alt="Logo">
                    <h1 class="text-xl font-bold md:text-2xl lg:text-3xl main">{{ $portal->name ?? "Null"  }}</h1>
                </a>
            </div>
        </div>
        <div>
            <h1 class="font-semibold text-md md:text-xl lg:text-xl default-text">{{ nepalidate(now()) }}</h1>
            <img class="w-40" src="/storage/redline.png" alt="l">
        </div>
    </div>

    <div class="bg-[#e9e9e9] flex justify-between items-center p-3">

        <div>
            <div class="md:hidden">
                <button id="menu-btn" class="text-3xl">
                    &#9776; <!-- Hamburger Icon -->
                </button>
            </div>

            <!-- Fullscreen Overlay with Sliding Menu -->
            <div id="overlay" class="fixed inset-0 z-20 hidden bg-black bg-opacity-50"></div>

            {{-- Sliding Menu --}}
            <div id="menu"
                class="fixed top-0 left-0 z-30 w-2/3 h-full text-white transition-transform duration-300 transform -translate-x-full bg-white">
                <div class="flex flex-col gap-4 p-6">

                    <form action="{{ route('search') }}" method="GET">
                        <input type="text" name="q" class="p-2 text-black rounded"
                            placeholder="समाचार खोज्नुहोस्...">
                    </form>
                    <a class="px-4 py-2 text-lg rounded hover:bg-yellow-500 {{ request()->is('/') ? 'bg-[#f93d01] text-white' : 'text-black' }}"
                        href="{{ route('home') }}">गृहपृष्ठ</a>
                    @foreach ($categories as $category)
                        @if ($category->title != 'News')
                            <a class="px-4 py-2 text-lg rounded hover:bg-yellow-500 {{ request()->is('category/' . $category->slug) ? 'bg-[#f93d01] text-white' : 'text-black' }}"
                                href="{{ route('categoryShow', $category->slug) }}">
                                {{ $category->nep_title }}
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- Menu For Large Screens --}}
            <div class="container hidden lg:pl-32 md:block">
                <div class="flex gap-0 md:gap-2 lg:gap-3">
                    <a class="px-3 py-1 border border-gray-300 rounded-3xl hover:bg-[#f93d01] hover:text-white {{ request()->is('/') ? 'bg-[#f93d01] text-white' : 'bg-white' }}"
                        href="{{ route('home') }}">गृहपृष्ठ</a>
                    @foreach ($categories as $category)
                        @if ($category->title != 'News')
                            <a class="px-3 py-1 border border-gray-300 rounded-3xl hover:bg-[#f93d01] hover:text-white {{ request()->is('category/' . $category->slug) ? 'bg-[#f93d01] text-white' : 'bg-white' }}"
                                href="{{ route('categoryShow', $category->slug) }}">{{ $category->nep_title }}</a>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <div class="hidden mr-10 md:block md:mr-24 lg:mr-52">
            <!-- Search Button -->
            <form action="{{ route('search') }}" method="GET">
                <div class="relative hover:cursor-pointer">
                    <span id="search-btn" class="text-2xl text-black">
                        <i class="fas fa-search"></i>
                    </span>
                </div>


                <!-- Fullscreen Search Bar -->
                <div id="search-modal" class="fixed inset-0 z-40 hidden bg-black bg-opacity-50">
                    <div class="relative flex items-center justify-center h-full">
                        <button id="close-search"
                            class="absolute text-3xl text-white top-4 right-6 hover:text-gray-300">
                            <i class="fas fa-times"></i>
                        </button>

                        <!-- Search Bar -->
                        <div id="search-bar"
                            class="w-full p-4 transition-transform duration-500 transform scale-90 bg-white rounded shadow-lg opacity-0 md:w-1/2"
                            style="transition-duration: 300ms;">
                            <input name="q" type="text"
                                class="w-full p-2 border border-gray-300 rounded focus:outline-none"
                                placeholder="समाचार खोज्नुहोस्...">
                        </div>
                    </div>
                </div>
            </form>
        </div>


    </div>
</nav>

<script>
    // hamburger
    document.addEventListener("DOMContentLoaded", function() {
        const menuBtn = document.getElementById('menu-btn');
        const menu = document.getElementById('menu');
        const overlay = document.getElementById('overlay');

        // Show the menu and overlay
        menuBtn.addEventListener('click', () => {
            menu.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        });

        // Hide the menu and overlay when clicking on overlay
        overlay.addEventListener('click', () => {
            menu.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });
    });



    // search


    document.addEventListener("DOMContentLoaded", function() {
        const searchBtn = document.getElementById('search-btn');
        const searchModal = document.getElementById('search-modal');
        const searchBar = document.getElementById('search-bar');
        const closeSearch = document.getElementById('close-search');

        // Show search modal with animation (slower open transition)
        searchBtn.addEventListener('click', () => {
            searchModal.classList.remove('hidden'); // Show modal
            setTimeout(() => {
                searchBar.classList.remove('scale-90',
                    'opacity-0'); // Animate search bar (slide in)
                searchBar.style.transitionDuration = '500ms'; // Opening slower (500ms)
            }, 10);
        });

        // Close modal with a faster transition
        const closeModal = () => {
            searchBar.style.transitionDuration = '300ms';
            searchBar.classList.add('scale-90', 'opacity-0');
            setTimeout(() => {
                searchModal.classList.add('hidden');
            }, 300);
        };

        // Close modal when clicking the cross icon
        closeSearch.addEventListener('click', closeModal);

        // Close search modal by clicking outside the search bar
        searchModal.addEventListener('click', (e) => {
            if (!searchBar.contains(e.target) && e.target !== searchBtn) {
                closeModal();
            }
        });
    });
</script>
