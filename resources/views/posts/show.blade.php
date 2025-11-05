@extends('layouts.app')
@section('titulo')
{{ $post->titulo }}
@endsection

@section('contenido')

<div class="container mx-auto md:flex justify-center ">

    <div class="md:w-4/12 p-5">
        <img src="{{ asset('uploads'). '/' . $post->imagen }}" alt="Imagen del post {{ $post->titulo }}"
            class="w-full h-2/4 object-cover">

        <div class="p-3 flex items-center gap-2">

            @php
            $mensaje = "Hola desde variable php";
            @endphp
            @auth

            <livewire:like-post :post="$post" />

            @endauth

        </div>

        <div>
            <p class="font-bold">{{ $post->user->username }}</p>
            <p class="text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
            <p>{{ $post->descripcion }}</p>
        </div>

        @auth
        @if($post->user_id === auth()->user()->id)
        <form action="{{ route('posts.destroy', $post) }}" method="POST">
            @method('DELETE')
            @csrf
            <input type="submit" value="Eliminar publicacion" class="
            bg-red-500
            hover:bg-red-600
            p-2
            rounded
            text-white
            font-bold
            mt-4
            cursor-pointer
            ">
        </form>
        @endif
        @endauth
    </div>

    <div class="md:w-4/12 ">

        <div class="bg-white p-6 rounded-lg shadow-xl">
            @auth
            <p class="text-xl font-bold text-center mb-4">Agrega un nuevo comentario</p>

            @if(session('mensaje'))
            <div class="bg-green-500 p-2 rounded-lg mb-6 text-white text-center font-bold">
                {{ session('mensaje') }}
            </div>
            @endif

            <form action="{{ route('comentarios.store', ['post' => $post, 'user' => $user]) }}" method="POST">
                @csrf
                <div class="mb-5">

                    <label for="comentario" class="mb-2 block text-gray-500 font-bold">
                        Comenta sobre la publicacion de: {{ $post->user->username }}
                    </label>

                    <textarea id="comentario" name="comentario" placeholder="Deja tu comentario en la publicacion"
                        class="border p-3 w-full rounded-lg @error('comentario')
                border-red-500
                @enderror"></textarea>

                    @error('comentario')
                    <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">
                        {{ $message }}
                    </p>
                    @enderror

                </div>

                <input type="submit" class="bg-sky-600 hover:bg-sky-700 transition-colors cursor-pointer
            uppercase font-bold w-full p-3 text-white rounded-lg" value="Comentar Publicacion">
            </form>
            @endauth

            @guest
            <p>Para comentar Crea una cuenta</p>
            @endguest

            <div class="bg-white shadow mb-5 max-h-96 overflow-y-scroll mt-10">
                @if ($post->comentarios->count())
                @foreach ($post->comentarios as $comentario)
                <div class="p-5 border-gray-300 border-b">
                    <a href="{{ route('posts.index', $comentario->user) }}" class="font-bold">
                        <img src="{{ asset('img/usuario.svg') }}" alt="imagen usuario" class="w-5">
                        {{ $comentario->user->username }}
                    </a>
                    <p>{{ $comentario->comentario }}</p>
                    <p class="text-sm text-gray-500">{{ $comentario->created_at->diffForHumans() }}</p>
                </div>
                @endforeach
                @else
                <p class="p-10 text-center">No hay comentarios en la publicacion</p>
                @endif
            </div>

        </div>

    </div>

</div>

@endsection