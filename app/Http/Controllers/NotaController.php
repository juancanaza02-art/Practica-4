<?php

namespace App\Http\Controllers;

use App\Models\Nota;
use App\Http\Requests\StoreNotaRequest;

class NotaController extends Controller
{
    public function index()
    {
        $notas = Nota::orderBy('fijada', 'desc')->orderBy('created_at', 'desc')->get();
        return view('notas.index', compact('notas'));
    }

    public function create()
    {
        return view('notas.create');
    }

    public function store(StoreNotaRequest $request)
    {
        Nota::create($request->validated());
        return redirect()->route('notas.index')->with('success', 'Nota guardada exitosamente.');
    }

    public function show(Nota $nota)
    {
        return view('notas.show', compact('nota'));
    }

    public function edit(Nota $nota)
    {
        return view('notas.edit', compact('nota'));
    }

    public function update(StoreNotaRequest $request, Nota $nota)
    {
        $nota->update($request->validated());
        return redirect()->route('notas.index')->with('success', 'Nota actualizada exitosamente.');
    }

    public function destroy(Nota $nota)
    {
        $nota->delete();
        return redirect()->route('notas.index')->with('success', 'Nota eliminada.');
    }
}
