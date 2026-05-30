@extends('layouts.app')

@section('content')
    <div class="arcade-grid-bg">
        <div class="dashboard-container">

            <div class="panel-header-frame">
                <div class="header-left">
                    <h1 class="neon-title-pink">Panel de Notas</h1>
                    <p class="panel-subtitle">// Historial de registros y apuntes activos</p>
                </div>
                <a href="{{ route('notas.create') }}" class="arcade-btn-add blue-neon">
                    + NUEVA NOTA
                </a>
            </div>

            <div class="arcade-grid">
                @forelse($notas as $nota)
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

                    <div class="arcade-card" style="--card-neon: {{ $neonColor }};">
                        <div>
                            <div class="card-top">
                                <h3 class="card-title">{{ $nota->titulo }}</h3>
                                @if ($nota->fijada)
                                    <span class="pin-indicator" title="Nota fijada en la parte superior">📌</span>
                                @endif
                            </div>

                            <span class="category-tag" style="color: {{ $neonColor }};">
                                // {{ $nota->categoria }}
                            </span>

                            <p class="card-body-text">
                                {{ $nota->contenido }}
                            </p>
                        </div>

                        <div class="card-footer">
                            <a href="{{ route('notas.show', $nota) }}" class="view-note-link"
                                style="--link-neon: {{ $neonColor }};">
                                [ VER NOTA ]
                            </a>

                            <div class="action-buttons">
                                <a href="{{ route('notas.edit', $nota) }}" class="action-icon-btn orange-neon"
                                    title="Editar Nota">
                                    ✏️
                                </a>

                                <form action="{{ route('notas.destroy', $nota) }}" method="POST"
                                    onsubmit="return confirm('¿Deseas eliminar de forma permanente este registro?')"
                                    style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-icon-btn pink-neon" title="Eliminar Nota">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-system-state">
                        <p class="empty-text">WARN: No se han detectado notas en la base de datos.</p>
                        <a href="{{ route('notas.create') }}" class="empty-link">> Inicializar nueva_nota.exe</a>
                    </div>
                @endforelse
            </div>

        </div>
    </div>

    <style>
        /* 1. Fondo de Cuadrícula Exacto al del Editar */
        .arcade-grid-bg {
            background-color: #0d0d0d;
            background-image:
                linear-gradient(rgba(45, 137, 255, 0.08) 1px, transparent 1px),
                linear-gradient(90deg, rgba(45, 137, 255, 0.08) 1px, transparent 1px);
            background-size: 20px 20px;
            min-height: calc(100vh - 70px);
            padding: 40px 20px;
            font-family: 'Courier New', Courier, monospace;
            color: #cdcdcd;
        }

        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* 2. Cabecera Rectangular Armonizada con el Marco del Editar */
        .panel-header-frame {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #141414;
            border: 2px solid #2d2d2d;
            padding: 22px 30px;
            border-radius: 6px;
            margin-bottom: 35px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.6);
        }

        .neon-title-pink {
            font-size: 1.8rem;
            color: #ff33cc;
            text-shadow:
                0 0 5px #ff33cc,
                0 0 10px #ff33cc;
            margin: 0;
            letter-spacing: -0.5px;
        }

        .panel-subtitle {
            color: #666;
            font-size: 0.85rem;
            margin-top: 4px;
        }

        /* 3. Botón de Creación Sincronizado */
        .arcade-btn-add {
            background: transparent;
            font-weight: bold;
            text-decoration: none;
            font-size: 0.95rem;
            cursor: pointer;
            padding: 12px 24px;
            border-radius: 25px;
            /* Mantiene la estética de cápsula de los botones de acción principales */
            transition: all 0.3s ease;
        }

        /* 4. Grid de Distribución */
        .arcade-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
            gap: 25px;
        }

        /* 5. Tarjetas con Curvatura Sutil Armónica */
        .arcade-card {
            background: #141414;
            border: 2px solid #2d2d2d;
            border-radius: 6px;
            /* Ajustado de esquinas muy redondeadas a esquinas de marco */
            padding: 22px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 240px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .arcade-card:hover {
            border-color: var(--card-neon);
            box-shadow:
                0 0 5px var(--card-neon),
                0 0 12px rgba(0, 0, 0, 0.6);
        }

        .card-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 8px;
        }

        .card-title {
            color: #ffffff;
            font-size: 1.15rem;
            font-weight: bold;
            margin: 0;
            word-break: break-word;
        }

        .pin-indicator {
            font-size: 1.05rem;
            filter: drop-shadow(0 0 3px #ffaa00);
        }

        .category-tag {
            font-size: 0.8rem;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 16px;
            letter-spacing: 0.5px;
        }

        .card-body-text {
            color: #aaaaaa;
            font-family: 'Segoe UI', sans-serif;
            /* Mantenemos el contenido limpio por legibilidad */
            font-size: 0.9rem;
            line-height: 1.5;
            margin-bottom: 20px;
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: pre-line;
        }

        /* 6. Footer del Elemento y Enlaces de Texto Neón */
        .card-footer {
            border-top: 1px dashed #2d2d2d;
            padding-top: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
        }

        .view-note-link {
            color: #cdcdcd;
            font-weight: bold;
            font-size: 0.85rem;
            text-decoration: none;
            transition: color 0.2s, text-shadow 0.2s;
        }

        .view-note-link:hover {
            color: var(--link-neon);
            text-shadow:
                0 0 4px var(--link-neon),
                0 0 8px var(--link-neon);
        }

        /* Botones de Iconos de Acción con Estructura Neón Redonda */
        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .action-icon-btn {
            background: transparent;
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            /* Botón circular estilizado */
            cursor: pointer;
            font-size: 0.85rem;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        /* Variaciones de Color de Neón Sincronizadas */
        .blue-neon {
            color: #00cccc;
            border: 2px solid #00cccc;
            box-shadow: 0 0 4px #00cccc;
        }

        .blue-neon:hover {
            background: #00cccc;
            color: #000;
            box-shadow: 0 0 12px #00cccc;
        }

        .orange-neon {
            color: #ffaa00;
            border: 2px solid #2d2d2d;
        }

        .orange-neon:hover {
            border-color: #ffaa00;
            box-shadow: 0 0 8px #ffaa00;
            background: rgba(255, 170, 0, 0.08);
        }

        .pink-neon {
            color: #ff33cc;
            border: 2px solid #2d2d2d;
        }

        .pink-neon:hover {
            border-color: #ff33cc;
            box-shadow: 0 0 8px #ff33cc;
            background: rgba(255, 51, 204, 0.08);
        }

        /* Mensaje de Error de Sistema Vacío */
        .empty-system-state {
            grid-column: 1/-1;
            text-align: center;
            background: #141414;
            padding: 50px 20px;
            border: 2px dashed #2d2d2d;
            border-radius: 6px;
        }

        .empty-text {
            color: #ff33cc;
            font-size: 0.9rem;
            margin-bottom: 12px;
        }

        .empty-link {
            color: #00cccc;
            text-decoration: none;
            font-weight: bold;
        }

        .empty-link:hover {
            text-shadow: 0 0 5px #00cccc;
        }
    </style>
@endsection
