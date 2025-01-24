<div>
    <footer class="py-10 mt-10 text-white bg-slate-700 ">
        <div class="container grid grid-cols-1 gap-8 mx-auto md:grid-cols-3">

            <!-- About Section -->
            <div>
                <h2 class="text-xl font-bold">हाम्रो बारेमा</h2>
                <p class="mt-3 text-gray-300">
                    हामी सूचना र समाचारलाई सरल र प्रभावकारी तरिकाले प्रयोगकर्ताहरूमा पुर्‍याउने लक्ष्यका साथ कार्यरत
                    छौं।
                </p>
            </div>

            <!-- Quick Links -->
            <div>
                <h2 class="text-xl font-bold">छिटो पहुँच लिंकहरू</h2>
                <ul class="mt-3 space-y-2 text-gray-300">
                    <li><a href="{{ route('home') }}" class="hover:text-[#f93d01]">मुख्य पृष्ठ</a></li>

                    <div class="grid grid-cols-4">
                        <div>
                            @foreach ($categories->slice(0, 4) as $category)
                                @if ($category->title != 'News')
                                    <li>
                                        <a href="{{ route('categoryShow', $category->slug ?? 'Null') }}"
                                            class="hover:text-[#f93d01]">
                                            {{ $category->nep_title }}
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </div>
                        <div>
                            @foreach ($categories->slice(4, 8) as $category)
                                @if ($category->title != 'News')
                                    <li>
                                        <a href="{{ route('categoryShow', $category->slug ?? 'Null') }}"
                                            class="hover:text-[#f93d01]">
                                            {{ $category->nep_title }}
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </ul>
            </div>

            <!-- Contact Information -->
            <div>
                <h2 class="text-xl font-bold">सम्पर्क जानकारी</h2>
                <ul class="mt-3 space-y-2 text-gray-300">
                    <li>फोन: <a href="tel:{{ $portal->phone ?? 'Null' }}"
                            class="hover:text-[#f93d01]">{{ $portal->phone ?? 'Null' }}</a></li>
                    <li>इमेल: <a href="mailto:{{ $portal->email ?? 'Null' }}"
                            class="hover:text-[#f93d01]">{{ $portal->email ?? 'Null' }}</a></li>
                    <li>ठेगाना: {{ $portal->address ?? 'Null' }}</li>
                </ul>

                <!-- Social Media Links -->
                <div class="flex mt-4 space-x-4">
                    <a href="{{ $portal->facebook ?? 'Null' }}" target="_blank"
                        class="text-gray-400 hover:text-[#f93d01]">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="{{ $portal->youtube ?? 'Null' }}" target="_blank"
                        class="text-gray-400 hover:text-[#f93d01]">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <a href="{{ $portal->instagram ?? 'Null' }}" target="_blank"
                        class="text-gray-400 hover:text-[#f93d01]">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="{{ $portal->whatsapp ?? 'Null' }}" target="_blank"
                        class="text-gray-400 hover:text-[#f93d01]">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>
        </div>
        <!-- Footer Bottom -->
        <div class="pt-4 mt-8 text-center text-gray-500 border-t border-gray-700">
            <p>&copy; {{ date('Y') }} {{ $portal->name ?? 'Null' }}। All Rights Reserved</p>
            <p>Designed by <a target="_blank" href="https://www.facebook.com/share/14mQJgKfix/"
                    class="text-blue-700 underline">Sohan Pokhrel</a></p>
        </div>
    </footer>

</div>
