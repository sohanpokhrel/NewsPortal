<x-frontend-default>
    <h2>Search Results for "{{ $query }}"</h2>

    @if ($posts->isEmpty() && $categories->isEmpty())
        <p>No results found.</p>
    @else
        <div>
            <h3>Categories</h3>
            @if (!$categories->isEmpty())
                <ul>
                    @foreach ($categories as $category)
                        <li>
                            <a href="{{ route('categoryShow', $category->slug) }}">{{ $category->title }}</a>
                        </li>
                    @endforeach
                </ul>
            @else
                <p>No categories found.</p>
            @endif
        </div>
        <div>
            <h3>Posts</h3>
            @if (!$posts->isEmpty())
                <ul>
                    @foreach ($posts as $post)
                        <li>
                            <a href="{{ route('postShow', $post->id) }}">{{ $post->title }}</a>
                        </li>
                    @endforeach
                </ul>
            @else
                <p>No posts found.</p>
            @endif
        </div>
    @endif

</x-frontend-default>
