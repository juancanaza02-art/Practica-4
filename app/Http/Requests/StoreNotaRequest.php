<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNotaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Obligatorio cambiar a true
    }

    public function rules(): array
    {
        return [
            'titulo' => 'required|max:120', // Máximo 120 caracteres según el requisito [cite: 92]
            'contenido' => 'required',
            'categoria' => 'required|in:Personal,Trabajo,Estudio,Ideas', // Opciones válidas [cite: 92]
            'fijada' => 'nullable|boolean'
        ];
    }

    // Mensajes personalizados en español exigidos por la guía [cite: 79, 97]
    public function messages(): array
    {
        return [
            'titulo.required' => 'Por favor, ingresa un título para la nota.',
            'titulo.max' => 'El título no puede superar los 120 caracteres.',
            'contenido.required' => 'El contenido de la nota no puede estar vacío.',
            'categoria.required' => 'Debes seleccionar una categoría.',
            'categoria.in' => 'La categoría seleccionada no es válida.',
        ];
    }
}
