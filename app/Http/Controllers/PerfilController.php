<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Model\usuario;

class PerfilController extends Controller
{

    public function procesarFormulario(Request $request)
{
    $request->validate([
        '_token' => 'required|same:'.csrf_token(),
        // Resto de validaciones
    ]);

    // Procesar el formulario
}
         public function cambiarFoto(Request $request)
{
    // Validar la imagen subida
    $this->validate($request, [
        'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // Obtener el usuario logueado
    $usuario = Auth::user();

    // Obtener la imagen subida
    $foto = $request->file('foto');

    // Generar un nombre de archivo único para la imagen
    $fileName = time() . '_' . $foto->getClientOriginalName();

    // Guardar la imagen en el servidor
    $path = $foto->storeAs('fotos', $fileName);

    // Actualizar la foto de perfil del usuario en la base de datos
    $usuario->foto = $path;
    $usuario->save();

    // Redirigir al usuario a la página de perfil
    return redirect('/perfil')->with('success', 'La foto de perfil se ha actualizado.');
}

 public function mostrarPerfil()
{
    $usuario = Auth::user();
    return view('perfil.perfil', ['usuario' => $usuario]);
}




}