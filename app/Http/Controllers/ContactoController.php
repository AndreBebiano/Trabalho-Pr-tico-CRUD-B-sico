<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use Illuminate\Http\Request;

class ContactoController extends Controller
{
    public function index()
    {
        $contactos = Contacto::orderBy('nome')->get();

        return view('contactos.index', compact('contactos'));
    }

    public function create()
    {
        return view('contactos.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => ['required', 'max:100'],
            'alcunha' => ['nullable', 'max:100'],
            'telemovel' => ['required', 'max:20'],
            'email' => ['nullable', 'email', 'max:120'],
            'localidade' => ['required', 'max:100'],
            'observacoes' => ['nullable', 'max:1000'],
        ]);

        Contacto::create($dados);

        return redirect()->route('contactos.index')->with('sucesso', 'Contacto criado com sucesso.');
    }

    public function show(Contacto $contacto)
    {
        return view('contactos.show', compact('contacto'));
    }

    public function edit(Contacto $contacto)
    {
        return view('contactos.edit', compact('contacto'));
    }

    public function update(Request $request, Contacto $contacto)
    {
        $dados = $request->validate([
            'nome' => ['required', 'max:100'],
            'alcunha' => ['nullable', 'max:100'],
            'telemovel' => ['required', 'max:20'],
            'email' => ['nullable', 'email', 'max:120'],
            'localidade' => ['required', 'max:100'],
            'observacoes' => ['nullable', 'max:1000'],
        ]);

        $contacto->update($dados);

        return redirect()->route('contactos.index')->with('sucesso', 'Contacto atualizado com sucesso.');
    }

    public function destroy(Contacto $contacto)
    {
        $contacto->delete();

        return redirect()->route('contactos.index')->with('sucesso', 'Contacto apagado com sucesso.');
    }
}
