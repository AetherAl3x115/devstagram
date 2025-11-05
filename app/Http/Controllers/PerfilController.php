<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Controllers\Hash;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash as FacadesHash;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class PerfilController extends Controller
{
    use ValidatesRequests;
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('perfil.index');
    }

    public function store(Request $request)
    {

        //Modificar Request
        $request->request->add(['username' => Str::slug($request->username)]);

        //Validacion
        $this->validate($request, [
            'username' => ['required', 'unique:users,username,' . Auth::user()->id, 'min:3', 'max:20', 'not_in:twitter,editar-perfil'],
            'emailold' => ['required', 'unique:users,email,' . Auth::user()->id, 'email', 'max:60'],
            'email' => 'required|max:60',
            'password' => ['required', 'min:8'],
            'new_password' => 'nullable|min:8',
            'new_confirm_password' => ['same:new_password'],
        ]);


        if (!Auth::attempt($request->only('email', 'password'), $request->remember)) {
            return back()->with('mensaje', 'Password incorrecto');
        } else {
            if ($request->imagen) {
                // Importar la librería de Gd usando el Driver
                $manager = new ImageManager(new Driver());

                $imagen = $request->file('imagen');

                $nombreImagen = Str::uuid() . "." . $imagen->extension();

                // Guardar la imagen al servidor
                $imagenServidor = $manager->read($imagen);

                // Redimencionamos la imagen con intervention
                $imagenServidor->scale(1000, 1000);

                // Agregamos la imagen a la  carpeta en public donde se guardaran las imagenes
                $imagenesPath = public_path('perfiles') . '/' . $nombreImagen;

                // Una vez procesada la imagen entonces guardamos la imagen en la carpeta que creamos
                $imagenServidor->save($imagenesPath);
            }

            $usuario = User::find(Auth::user()->id);

            $usuario->username = $request->username;

            $usuario->email = $request->emailold;

            $usuario->password = $request->new_password ?? Auth::user()->password;




            $usuario->imagen = $nombreImagen ?? Auth::user()->imagen ?? '';

            $usuario->save();
        }
        //Redireccionar
        return redirect()->route('posts.index', $usuario->username);
    }
}
