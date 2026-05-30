@extends('layouts.app')

@section('content')
    <div class="arcade-grid-bg">
        <div class="note-show-frame">

            <header class="frame-header">
                @php
                    // Sincronización exacta de colores neón por categoría
                    $neonColor = '#00cccc'; // Personal -> Cyan
                    if ($nota->categoria == 'Trabajo') {
                        $neonColor = '#ffaa00';
                    }
                    // Trabajo -> Naranja
                    elseif ($nota->categoria == 'Estudio') {
                        $neonColor = '#33ff33';
                    }
                    // Estudio -> Verde
                    elseif ($nota->categoria == 'Ideas') {
                        $neonColor = '#ff33cc';
                    } // Ideas -> Rosado
                @endphp

                <div class="header-top">
                    <span class="category-indicator"
                        style="color: {{ $neonColor }}; border-color: {{ $neonColor }}; box-shadow: 0 0 5px {{ $neonColor }};">
                        // {{ $nota->categoria }}
                    </span>
                    @if ($nota->fijada)
                        <span class="pin-badge" title="Esta nota está fijada">📌 FIJADA</span>
                    @endif
                </div>

                <h1 class="note-title-display" style="text-shadow: 0 0 8px {{ $neonColor }}; color: #ffffff;">
                    {{ $nota->titulo }}
                </h1>
            </header>

            <div class="note-content-display">
                <div class="terminal-topbar">
                    <span class="terminal-dot red"></span>
                    <span class="terminal-dot yellow"></span>
                    <span class="terminal-dot green"></span>
                    <span class="terminal-text">view_body.txt</span>
                </div>
                <div class="terminal-body">
                    {{ $nota->contenido }}
                </div>
            </div>

            <div class="system-meta-data">
                <span>REGISTRO ID: #{{ $nota->id ?? '0' }}</span>
                <span>ÚLTIMA MODIFICACIÓN:
                    {{ $nota->updated_at ? $nota->updated_at->format('d/m/Y H:i') : date('d/m/Y H:i') }}</span>
            </div>

            <div class="button-action-group">
                <a href="{{ route('notas.index') }}" class="arcade-btn-show blue-neon">
                    ◀ Volver al Panel
                </a>
                <div class="right-buttons">
                    <a href="{{ route('notas.edit', $nota) }}" class="arcade-btn-show orange-neon">
                        Editar Nota ✏️
                    </a>
                    <form action="{{ route('notas.destroy', $nota) }}" method="POST"
                        onsubmit="return confirm('¿Seguro que deseas eliminar esta nota permanentemente?')"
                        style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="arcade-btn-show pink-neon">
                            Eliminar 🗑️
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <style>
        /* 1. Fondo de Cuadrícula Arcade Idéntico */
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
            color: #cdcdcd;
        }

        /* 2. Estructura del Contenedor Show */
        .note-show-frame {
            background: #141414;
            border: 2px solid #2d2d2d;
            border-radius: 6px;
            padding: 35px;
            width: 100%;
            max-width: 750px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.7);
        }

        /* 3. Encabezado de Visualización */
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .category-indicator {
            font-size: 0.75rem;
            font-weight: bold;
            padding: 4px 10px;
            border: 1px solid;
            border-radius: 4px;
            background: rgba(0, 0, 0, 0.4);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .pin-badge {
            font-size: 0.75rem;
            color: #ffaa00;
            font-weight: bold;
            text-shadow: 0 0 4px #ffaa00;
        }

        .note-title-display {
            font-size: 2rem;
            font-weight: bold;
            margin: 0 0 25px 0;
            word-break: break-word;
            line-height: 1.3;
        }

        /* 4. Caja de Texto Tipo Terminal */
        .note-content-display {
            background: #080808;
            border: 2px solid #2d2d2d;
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 15px;
        }

        .terminal-topbar {
            background: #181818;
            padding: 8px 15px;
            display: flex;
            align-items: center;
            gap: 6px;
            border-bottom: 1px solid #2d2d2d;
        }

        .terminal-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
        }

        .terminal-dot.red {
            background: #ff5f56;
        }

        .terminal-dot.yellow {
            background: #ffbd2e;
        }

        .terminal-dot.green {
            background: #27c93f;
        }

        .terminal-text {
            color: #555;
            font-size: 0.75rem;
            margin-left: 6px;
        }

        .terminal-body {
            padding: 25px;
            color: #e0e0e0;
            font-family: 'Segoe UI', sans-serif;
            /* Tipografía limpia para que leer textos largos no canse la vista */
            font-size: 1.05rem;
            line-height: 1.6;
            white-space: pre-line;
            word-break: break-word;
            min-height: 150px;
        }

        /* 5. Metadatos Técnicos del Sistema */
        .system-meta-data {
            display: flex;
            justify-content: space-between;
            color: #444;
            font-size: 0.7rem;
            padding: 0 5px;
            margin-bottom: 35px;
        }

        /* 6. Grupo de Botones de Control Sincronizados */
        .button-action-group {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px dashed #2d2d2d;
            padding-top: 25px;
        }

        .right-buttons {
            display: flex;
            gap: 15px;
        }

        .arcade-btn-show {
            padding: 10px 20px;
            border-radius: 25px;
            /* Estilo cápsula neón */
            font-weight: bold;
            text-decoration: none;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            background: transparent;
            display: inline-flex;
            align-items: center;
        }

        /* Variaciones de Color de Neón Exactas de la App */
        .blue-neon {
            color: #00cccc;
            border: 2px solid #00cccc;
            box-shadow: 0 0 4px #00cccc;
        }

        .blue-neon:hover {
            background: #00cccc;
            color: #000;
            box-shadow: 0 0 15px #00cccc;
        }

        .orange-neon {
            color: #ffaa00;
            border: 2px solid #ffaa00;
            box-shadow: 0 0 4px #ffaa00;
        }

        .orange-neon:hover {
            background: #ffaa00;
            color: #000;
            box-shadow: 0 0 15px #ffaa00;
        }

        .pink-neon {
            color: #ff33cc;
            border: 2px solid #ff33cc;
            box-shadow: 0 0 4px #ff33cc;
        }

        .pink-neon:hover {
            background: #ff33cc;
            color: #000;
            box-shadow: 0 0 15px #ff33cc;
        }
    </style>
@endsection
