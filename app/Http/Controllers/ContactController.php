<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'email' => 'required|email',
            'asunto' => 'required|string|max:200',
            'mensaje' => 'required|string'
        ]);
        
        // Aquí puedes enviar correo o guardar en BD
        // Mail::to('tuemail@example.com')->send(new ContactMail($validated));
        
        return back()->with('success', 'Mensaje enviado correctamente');
    }
}