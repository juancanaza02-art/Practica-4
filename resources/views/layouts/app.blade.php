<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NotasApp - Sistema de Control</title>
    <style>
        /* Reset e Identidad Visual Global */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Courier New', Courier, monospace;
        }

        body {
            background-color: #0d0d0d;
            /* Fondo base ultra oscuro */
            color: #cdcdcd;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* 1. Navbar Estilo Consola/Comandos */
        .header {
            background: #141414;
            border-bottom: 2px solid #2d2d2d;
            padding: 14px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.8);
        }

        /* Logo con Neón Integrado */
        .logo {
            font-size: 1.3rem;
            font-weight: bold;
            color: #ff33cc;
            text-decoration: none;
            letter-spacing: 1px;
            text-shadow: 0 0 5px #ff33cc;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: text-shadow 0.3s;
        }

        .logo:hover {
            text-shadow: 0 0 10px #ff33cc, 0 0 20px #ff33cc;
        }

        .logo span {
            color: #00cccc;
            text-shadow: 0 0 5px #00cccc;
        }

        .logo:hover span {
            text-shadow: 0 0 10px #00cccc, 0 0 20px #00cccc;
        }

        /* Indicador de Estado del Sistema */
        .system-badge {
            font-size: 0.75rem;
            color: #33ff33;
            font-weight: bold;
            border: 1px solid #33ff33;
            padding: 6px 14px;
            border-radius: 4px;
            background: rgba(51, 255, 51, 0.05);
            box-shadow: 0 0 6px rgba(51, 255, 51, 0.2);
            letter-spacing: 1px;
            text-transform: uppercase;
            animation: pulse 2s infinite alternate;
        }

        /* 2. Contenedor de Alertas Flotantes (Sistemas) */
        .alert-container {
            max-width: 1200px;
            width: 100%;
            margin: 20px auto 0 auto;
            padding: 0 20px;
        }

        .alert-success {
            background: rgba(51, 255, 51, 0.08);
            border: 2px solid #33ff33;
            color: #33ff33;
            padding: 12px 20px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 0.85rem;
            box-shadow: 0 0 10px rgba(51, 255, 51, 0.15);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Animación sutil de pulso para el Badge */
        @keyframes pulse {
            0% {
                box-shadow: 0 0 4px rgba(51, 255, 51, 0.2);
                opacity: 0.8;
            }

            100% {
                box-shadow: 0 0 12px rgba(51, 255, 51, 0.5);
                opacity: 1;
            }
        }

        /* Ajuste para scrollbars al estilo retro */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #0d0d0d;
        }

        ::-webkit-scrollbar-thumb {
            background: #2d2d2d;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #00cccc;
        }
    </style>
</head>

<body>

    <header class="header">
        <a href="{{ route('notas.index') }}" class="logo">
            📝 NOTAS<span>.APP</span>
        </a>
        <div class="system-badge">
            ● SISTEMA ACTIVO
        </div>
    </header>

    @if (session('success'))
        <div class="alert-container">
            <div class="alert-success">
                [OK] {{ session('success') }}
            </div>
        </div>
    @endif

    @yield('content')

</body>

</html>
