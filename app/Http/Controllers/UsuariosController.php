<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;



class UsuariosController extends Controller
{
    //

     public function mostrarRegistro()
    {
        return view('registro');
    }

    public function hacerRegistro(Request $request)
    {
        
        $request->validate([

            'nombre' =>'required|max:50',
            'email' => 'required|unique:users|min:5',
            'password' =>'required|confirmed|min:3'

        ]);

        //dd($request);
        $rol = 'usuario';
        User::create([

            'name' => $request->nombre,
            'rol' => $request->rol ?? 'usuario',
            'email' => $request->email,
            'password' => Hash::make($request->password),


        ]);

        return back();
    }




}



