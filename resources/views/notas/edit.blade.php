@extends('layouts.app')

@section('content')
    <div class="arcade-grid-bg">
        <div class="note-edit-frame">
            <header class="frame-header">
                <div class="pixel-logo">
                    <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="40" height="40" fill="transparent" />
                        <path d="M6 34V6H20L22 8H34V32H20L18 30L16 32V34H6Z" fill="#2D2D2D" stroke="#CDCDCD"
                            stroke-width="2" />
                        <path d="M16 12L18 10L20 12" stroke="#CDCDCD" stroke-width="2" />
                        <rect x="24" y="14" width="6" height="2" fill="#CDCDCD" />
                        <rect x="24" y="18" width="6" height="2" fill="#CDCDCD" />
                        <rect x="24" y="22" width="6" height="2" fill="#CDCDCD" />
                    </svg>
                </div>
                <h1 class="neon-title">Editar Nota</h1>
            </header>

            <form action="{{ route('notas.update', $nota) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="input-group">
                    <label for="titulo" class="grey-label">Título:</label>
                    <input type="text" id="titulo" name="titulo" value="{{ old('titulo', $nota->titulo) }}"
                        class="pixel-input glowing-border" autofocus>
                    @error('titulo')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <div class="input-group">
                    <label for="contenido" class="grey-label">Contenido:</label>
                    <textarea id="contenido" name="contenido" rows="5" class="pixel-input glowing-border">{{ old('contenido', $nota->contenido) }}</textarea>
                    @error('contenido')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <div class="input-group">
                    <label for="categoria" class="grey-label">Categoría:</label>
                    <select id="categoria" name="categoria" class="pixel-input glowing-border">
                        <option value="Personal" {{ old('categoria', $nota->categoria) == 'Personal' ? 'selected' : '' }}>
                            Personal</option>
                        <option value="Trabajo" {{ old('categoria', $nota->categoria) == 'Trabajo' ? 'selected' : '' }}>
                            Trabajo</option>
                        <option value="Estudio" {{ old('categoria', $nota->categoria) == 'Estudio' ? 'selected' : '' }}>
                            Estudio</option>
                    </select>
                    @error('categoria')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <div class="input-group checkbox-group">
                    <input type="hidden" name="fijada" value="0">
                    <input type="checkbox" id="fijada" name="fijada" value="1"
                        {{ old('fijada', $nota->fijada) ? 'checked' : '' }} class="pixel-checkbox">
                    <label for="fijada" class="grey-label">Fijar nota en la parte superior</label>
                </div>

                <div class="button-group">
                    <button type="submit" class="arcade-btn green-neon">Actualizar Nota</button>
                    <a href="{{ route('notas.index') }}" class="arcade-btn blue-neon">Cancelar</a>
                </div>
            </form>
        </div>
    </div>

    <style>
        /* 1. Fondo de Cuadrícula Arcade */
        .arcade-grid-bg {
            background-color: #0d0d0d;
            background-image:
                linear-gradient(rgba(45, 137, 255, 0.1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(45, 137, 255, 0.1) 1px, transparent 1px);
            background-size: 20px 20px;
            min-height: calc(100vh - 60px);
            /* Ajusta según tu navbar */
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
            color: #cdcdcd;
            font-family: 'Courier New', Courier, monospace;
            /* Fuente monoespaciada para estilo pixel */
        }

        /* 2. Marco Principal */
        .note-edit-frame {
            background: #141414;
            border: 2px solid #cdcdcd;
            border-radius: 8px;
            padding: 30px;
            width: 100%;
            max-width: 650px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.7);
        }

        /* 3. Encabezado */
        .frame-header {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .neon-title {
            font-size: 2.2rem;
            color: #ff33cc;
            text-shadow:
                0 0 5px #ff33cc,
                0 0 10px #ff33cc,
                0 0 20px #ff33cc,
                0 0 40px #ff33cc;
            margin: 0;
        }

        /* 4. Formulario e Inputs */
        .input-group {
            margin-bottom: 20px;
        }

        .grey-label {
            color: #999;
            display: block;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .pixel-input {
            background: #0d0d0d;
            border: 2px solid #2d2d2d;
            color: #cdcdcd;
            padding: 12px;
            width: 100%;
            border-radius: 4px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .glowing-border:focus {
            outline: none;
            border-color: #00cccc;
            box-shadow:
                0 0 3px #00cccc,
                0 0 6px #00cccc;
        }

        textarea.pixel-input {
            resize: vertical;
        }

        /* 5. Checkbox Personalizado */
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 25px;
            margin-bottom: 30px;
        }

        .pixel-checkbox {
            appearance: none;
            width: 20px;
            height: 20px;
            border: 2px solid #cdcdcd;
            border-radius: 2px;
            background: #1a1a1a;
            cursor: pointer;
            position: relative;
        }

        .pixel-checkbox:checked::after {
            content: '✔';
            position: absolute;
            color: #33ff33;
            font-size: 1.2rem;
            left: 2px;
            top: -3px;
        }

        /* 6. Botones Neón */
        .button-group {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 10px;
        }

        .arcade-btn {
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: bold;
            text-decoration: none;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s;
        }

        .green-neon {
            background: transparent;
            color: #33ff33;
            border: 2px solid #33ff33;
            box-shadow:
                0 0 3px #33ff33,
                0 0 6px #33ff33;
        }

        .green-neon:hover {
            background: #33ff33;
            color: #000;
            box-shadow:
                0 0 10px #33ff33,
                0 0 20px #33ff33,
                0 0 40px #33ff33;
        }

        .blue-neon {
            background: transparent;
            color: #00cccc;
            border: 2px solid #00cccc;
            box-shadow:
                0 0 3px #00cccc,
                0 0 6px #00cccc;
        }

        .blue-neon:hover {
            background: #00cccc;
            color: #000;
            box-shadow:
                0 0 10px #00cccc,
                0 0 20px #00cccc,
                0 0 40px #00cccc;
        }

        /* 7. Mensajes de Error */
        .error-msg {
            color: #ff4d4d;
            font-size: 0.8rem;
            margin-top: 5px;
            display: block;
        }
    </style>
@endsection
