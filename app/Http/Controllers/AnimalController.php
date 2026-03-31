<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Animal;

class AnimalController extends Controller
{
    public function index() { return view('login'); }
    
    public function login(Request $request) {
        $username = $request->input('username');
        $password = $request->input('password');

    // 2. Buscar si existe un animal con ese nombre
    $animal = Animal::where('name', $username)->first();

    // 3. Validar si existe y si la contraseña coincide
    if ($animal && Hash::check($password, $animal->pass)) {
        // Éxito: Guardar en sesión o redirigir
        session(['animal_id' => $animal->id]);
        return back()->with('status', '¡Bienvenido!');
    }

    // 4. Fallo: Regresar con error
    return back()->with(['status' => 'Credenciales incorrectas']);
    }
}
