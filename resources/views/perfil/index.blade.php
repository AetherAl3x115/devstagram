@extends('layouts.app')
@section('titulo')
Editar Perfil: {{ auth()->user()->username }}
@endsection

@section('contenido')

<div class="md:flex md:justify-center">

    <div class="md:w-1/2 bg-white shadow p-6">

        <form action="{{ route('perfil.store') }}" method="POST" enctype="multipart/form-data" class="mt-10 md:mt-0">

            @csrf
            @if(session('mensaje'))
            <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">
                {{ session('mensaje') }}
            </p>
            @endif

            <div class="mb-5">
                <label for="username" class="mb-2 block uppercase text-gray-500 font-bold">
                    Username:
                </label>

                <input type="text" id="username" name="username" placeholder="Tu nombre de usuario" class="border p-3 w-full rounded-lg @error('username')
    border-red-500
@enderror" value="{{ old('username') ?? auth()->user()->username }}">
                @error('username')
                <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">
                    {{ $message }}
                </p>
                @enderror

            </div>

            <div class="mb-5">
                <label for="email" class="mb-2 block uppercase text-gray-500 font-bold">
                    Email:
                </label>

                <input type="email" id="emailold" name="emailold" placeholder="Tu correo electronico" class="border p-3 w-full rounded-lg 
@error('emailold')
    border-red-500
@enderror
" value="{{ old('emailold') ?? auth()->user()->email }}">

                @error('email')
                <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">
                    {{ $message }}
                </p>
                @enderror

            </div>

            <input type="email" id="email" name="email" value="{{ auth()->user()->email }}" hidden>


            <div class="mb-5">
                <label for="password" class="mb-2 block uppercase text-gray-500 font-bold">
                    Password:
                </label>

                <input type="password" id="password" name="password"
                    placeholder="Ingresa tu Password para confirmar identidad" class="border p-3 w-full rounded-lg
@error('password')
    border-red-500
@enderror
" value="">

                @error('password')
                <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">
                    {{ $message }}
                </p>
                @enderror

            </div>

            <!-- Cambiar password  -->
            <div class="border m-4 p-4">

                <p class="text-blue-600 uppercase font-bold">Opcional</p>

                <div class="mb-5">
                    <label for="passwordnew" class="mb-2 block uppercase text-gray-500 font-bold">
                        Coloca nuevo Password:
                    </label>

                    <input type="password" id="new_password" name="new_password" autocomplete="password"
                        placeholder="Ingrese nuevo Password (opcional)" class="border p-3 w-full rounded-lg
@error('new_password')
    border-red-500
@enderror
" value="">

                    @error('new_password')
                    <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">
                        {{ $message }}
                    </p>
                    @enderror

                </div>

                <div class="mb-5">
                    <label for="new_confirm_password" class="mb-2 block uppercase text-gray-500 font-bold">
                        Repetir Password:
                    </label>

                    <input type="password" id="new_confirm_password" name="new_confirm_password"
                        placeholder="Repite Password nuevo" class="border p-3 w-full rounded-lg
@error('new_confirm_password')
    border-red-500
@enderror
" value="">

                    @error('new_confirm_password')
                    <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">
                        {{ $message }}
                    </p>
                    @enderror

                </div>

            </div>
            <div class="mb-5">
                <label for="imagen" class="mb-2 block uppercase text-gray-500 font-bold">
                    Imagen Perfil:
                </label>

                <input type="file" id="imagen" name="imagen" accept=".jpg, .jpeg, .png, .web"
                    class="border p-3 w-full rounded-lg cursor-pointer" value="">

            </div>

            <input type="submit" class="bg-sky-600 hover:bg-sky-700 transition-colors cursor-pointer
uppercase font-bold w-full p-3 text-white rounded-lg" value="Guardar cambios">

        </form>

    </div>

</div>

@endsection