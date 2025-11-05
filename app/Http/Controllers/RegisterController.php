<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;

use Illuminate\Http\Request;
use Illuminate\Foundation\Validation\ValidatesRequests;

use Illuminate\Support\Facades\Auth;



class RegisterController extends Controller
{
    use ValidatesRequests;
    //
    public function index()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        //acceder a un valor en especifico para ver que se esta enviando
        // dd($request->get('name'));

        //Modificar Request
        $request->request->add(['username' => Str::slug($request->username)]);

        //Validacion
        $this->validate($request, [
            'name' => 'required|max:30',
            'username' => 'required|unique:users|min:3|max:20',
            'email' => 'required|unique:users|email|max:60',
            'password' => 'required|confirmed|min:8'
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => $request->password
        ]);

        //Autenticar usuario
        Auth::attempt([
            'email' => $request->email,
            'password' => $request->password
        ]);

        //Redireccionar:
        return redirect()->route('posts.index', Auth::user()->username);
    }
}
