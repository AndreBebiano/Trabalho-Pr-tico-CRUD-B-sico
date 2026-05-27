<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use Illuminate\Http\Request;

class ContactoController extends Controller
{
    public function index()
    {
        return view('index', [
            'contactos' => Contacto::orderBy('nome')->get(),
        ]);
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        Contacto::create($request->validate($this->rules()));

        return redirect()
            ->route('contactos.index')
            ->with('sucesso', 'Contacto criado com sucesso.');
    }

    public function show(Contacto $contacto)
    {
        return view('show', compact('contacto'));
    }

    public function edit(Contacto $contacto)
    {
        return view('edit', compact('contacto'));
    }

    public function update(Request $request, Contacto $contacto)
    {
        $contacto->update($request->validate($this->rules()));

        return redirect()
            ->route('contactos.index')
            ->with('sucesso', 'Contacto atualizado com sucesso.');
    }

    public function destroy(Contacto $contacto)
    {
        $contacto->delete();

        return redirect()
            ->route('contactos.index')
            ->with('sucesso', 'Contacto apagado com sucesso.');
    }

    private function rules(): array
    {
        return [
            'nome' => ['required', 'max:100'],
            'alcunha' => ['nullable', 'max:100'],
            'telemovel' => ['required', 'max:20'],
            'email' => ['nullable', 'email', 'max:120'],
            'localidade' => ['required', 'max:100'],
            'observacoes' => ['nullable', 'max:1000'],
        ];
    }
}
