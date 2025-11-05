<div>
    @if ($posts->count())

    <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 m-24 bg-white p-4">
        @foreach ($posts as $post)
        <div class="shadow-lg p-4 border">
            <a href="{{ route('posts.show', ['post' => $post, 'user' => $post->user]) }}">
                <img src="{{ asset('uploads'). '/' . $post->imagen }}" alt="Imagen del post {{ $post->titulo }}"
                    class="w-72 h-56 object-cover">
                <p class="font-bold text-gray-600 text-sm mt-2">{{ $post->titulo }}</p>
                <hr>
                <span class="font-light text-sm">
                    {{ $post->descripcion }}
                </span>
            </a>
        </div>
        @endforeach
        <div class="mx-auto items-center">
            {{ $posts->links('pagination::tailwind') }}
        </div>
    </div>

    @else
    <p class="text-center">No hay posts, sigue a alguien para poder mostrar su posts</p>
    @endif
</div>