@extends('layouts.app')

@section('content')
    <div class="arcade-grid-bg">
        <div class="note-create-frame">

            <header class="frame-header">
                <div class="header-icon-box">
                    <svg width="35" height="35" viewBox="0 0 24 24" fill="none" stroke="#ff33cc" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                </div>
                <h1 class="neon-title-pink">Nueva Nota</h1>
            </header>

            <p class="system-instruction">// Ingrese la información para la nueva nota</p>

            <form action="{{ route('notas.store') }}" method="POST" class="arcade-form">
                @csrf

                <div class="input-container">
                    <label for="titulo" class="input-label">TÍTULO DEL REGISTRO:</label>
                    <input type="text" id="titulo" name="titulo" value="{{ old('titulo') }}" class="pixel-input"
                        placeholder="Escriba el título aquí..." autofocus>
                    @error('titulo')
                        <span class="error-neon">⚠️ ERROR: {{ $message }}</span>
                    @enderror
                </div>

                <div class="input-container">
                    <label for="contenido" class="input-label">CONTENIDO / DATA:</label>
                    <textarea id="contenido" name="contenido" rows="6" class="pixel-input"
                        placeholder="Ingrese el cuerpo de la nota...">{{ old('contenido') }}</textarea>
                    @error('contenido')
                        <span class="error-neon">⚠️ ERROR: {{ $message }}</span>
                    @enderror
                </div>

                <div class="input-container">
                    <label for="categoria" class="input-label">CLASIFICACIÓN:</label>
                    <select id="categoria" name="categoria" class="pixel-input select-style">
                        <option value="" disabled {{ old('categoria') == '' ? 'selected' : '' }}>-- Seleccione
                            Categoría --</option>
                        <option value="Personal" {{ old('categoria') == 'Personal' ? 'selected' : '' }}>PERSONAL
                        </option>
                        <option value="Trabajo" {{ old('categoria') == 'Trabajo' ? 'selected' : '' }}>TRABAJO
                        </option>
                        <option value="Estudio" {{ old('categoria') == 'Estudio' ? 'selected' : '' }}>ESTUDIO
                        </option>
                        <option value="Ideas" {{ old('categoria') == 'Ideas' ? 'selected' : '' }}>IDEAS </option>
                    </select>
                    @error('categoria')
                        <span class="error-neon">⚠️ ERROR: {{ $message }}</span>
                    @enderror
                </div>

                <div class="checkbox-container">
                    <label class="pixel-checkbox-wrapper">
                        <input type="hidden" name="fijada" value="0">
                        <input type="checkbox" name="fijada" value="1" {{ old('fijada') ? 'checked' : '' }}>
                        <span class="custom-check"></span>
                        <span class="checkbox-text">FIJAR NOTA EN EL PANEL SUPERIOR</span>
                    </label>
                </div>

                <div class="form-actions">
                    <button type="submit" class="arcade-btn green-neon">
                        GUARDAR REGISTRO
                    </button>
                    <a href="{{ route('notas.index') }}" class="arcade-btn-cancel blue-neon">
                        ABORTAR
                    </a>
                </div>
            </form>

        </div>
    </div>

    <style>
        /* 1. Fondo Galáctico Sincronizado */
        .arcade-grid-bg {
            background-color: #0d0d0d;
            background-image:
                linear-gradient(rgba(45, 137, 255, 0.08) 1px, transparent 1px),
                linear-gradient(90deg, rgba(45, 137, 255, 0.08) 1px, transparent 1px);
            background-size: 20px 20px;
            min-height: calc(100vh - 70px);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
            font-family: 'Courier New', Courier, monospace;
        }

        /* 2. Marco del Formulario */
        .note-create-frame {
            background: #141414;
            border: 2px solid #2d2d2d;
            border-radius: 6px;
            padding: 40px;
            width: 100%;
            max-width: 650px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.8);
        }

        .frame-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 5px;
        }

        .header-icon-box {
            filter: drop-shadow(0 0 5px #ff33cc);
        }

        .neon-title-pink {
            color: #ff33cc;
            font-size: 2rem;
            text-shadow: 0 0 10px #ff33cc;
            margin: 0;
        }

        .system-instruction {
            color: #555;
            font-size: 0.8rem;
            margin-bottom: 30px;
            text-transform: uppercase;
        }

        /* 3. Inputs Estilizados */
        .input-container {
            margin-bottom: 25px;
        }

        .input-label {
            display: block;
            color: #888;
            font-size: 0.85rem;
            font-weight: bold;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }

        .pixel-input {
            width: 100%;
            background: #080808;
            border: 2px solid #2d2d2d;
            color: #ffffff;
            padding: 12px 15px;
            font-size: 1rem;
            border-radius: 4px;
            outline: none;
            transition: all 0.3s;
        }

        .pixel-input:focus {
            border-color: #00cccc;
            box-shadow: 0 0 8px #00cccc;
        }

        .pixel-input::placeholder {
            color: #333;
        }

        .select-style {
            cursor: pointer;
        }

        /* 4. Checkbox Personalizado */
        .checkbox-container {
            margin-bottom: 35px;
        }

        .pixel-checkbox-wrapper {
            display: flex;
            align-items: center;
            cursor: pointer;
            user-select: none;
            gap: 12px;
        }

        .pixel-checkbox-wrapper input {
            display: none;
        }

        .custom-check {
            width: 20px;
            height: 20px;
            border: 2px solid #2d2d2d;
            background: #080808;
            border-radius: 4px;
            position: relative;
        }

        .pixel-checkbox-wrapper input:checked+.custom-check {
            border-color: #ffaa00;
            box-shadow: 0 0 8px #ffaa00;
        }

        .pixel-checkbox-wrapper input:checked+.custom-check::after {
            content: "✔";
            position: absolute;
            top: -2px;
            left: 2px;
            color: #ffaa00;
            font-size: 1.1rem;
        }

        .checkbox-text {
            color: #cdcdcd;
            font-size: 0.85rem;
            font-weight: bold;
        }

        /* 5. Mensajes de Error Neón */
        .error-neon {
            color: #ff5f56;
            font-size: 0.75rem;
            display: block;
            margin-top: 8px;
            font-weight: bold;
            text-shadow: 0 0 5px rgba(255, 95, 86, 0.3);
        }

        /* 6. Botones de Acción */
        .form-actions {
            display: flex;
            gap: 20px;
            align-items: center;
            justify-content: center;
        }

        .arcade-btn {
            padding: 14px 28px;
            border-radius: 30px;
            font-weight: bold;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid;
            background: transparent;
            text-transform: uppercase;
        }

        .green-neon {
            color: #33ff33;
            border-color: #33ff33;
            box-shadow: 0 0 5px #33ff33;
        }

        .green-neon:hover {
            background: #33ff33;
            color: #000;
            box-shadow: 0 0 20px #33ff33;
            transform: translateY(-2px);
        }

        .arcade-btn-cancel {
            padding: 10px 20px;
            border-radius: 30px;
            font-weight: bold;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s;
            border: 2px solid #00cccc;
            color: #00cccc;
            background: transparent;
        }

        .arcade-btn-cancel:hover {
            background: #00cccc;
            color: #000;
            box-shadow: 0 0 15px #00cccc;
        }
    </style>
@endsection
