<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalculadoraController extends Controller
{
    public function index() { return view('ejercicios.ejercicio1'); }

    public function calcular(Request $request) {
        $num1 = $request->input('num1');
        $num2 = $request->input('num2');
        $operacion = $request->input('operacion');
        switch($operacion) {
            case 'add': $resultado = $num1 + $num2; break;
            case 'sub': $resultado = $num1 - $num2; break;
            case 'mul': $resultado = $num1 * $num2; break;
            case 'div': $resultado = $num2 != 0 ? $num1 / $num2 : 'Error: división por 0'; break;
        }
        return view('ejercicios.ejercicio1', ['resultado' => $resultado]);
    }
}
