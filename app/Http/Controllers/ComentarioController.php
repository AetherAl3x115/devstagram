<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Validation\ValidatesRequests;

class ComentarioController extends Controller
{
    use ValidatesRequests;
    public function store(Request $request, User $user, Post $post)
    {
        //Validar
        $this->validate($request, [
            'comentario' => 'required|max:255',
        ]);

        //Almacenar
        Comentario::create([
            'user_id' => Auth::user()->id,
            'post_id' => $post->id,
            'comentario' => $request->comentario,
        ]);

        //Imprimir resultado
        return back()->with('mensaje', 'Comentario realizado correctamente');
    }
}
