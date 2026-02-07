<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CrisomDev - Inicio</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-900 text-white font-sans antialiased">
    <div class="min-h-screen flex items-center justify-center">
        <div class="text-center">
            <h1 class="text-5xl font-bold text-indigo-500 mb-4">Hola, soy CrisomDev</h1>
            <p class="text-xl text-gray-400">Desarrollador de Software & Soluciones Tecnológicas.</p>
            <div class="mt-8">
                <a href="{{ route('proyectos.index') }}"
                    class="px-6 py-3 bg-indigo-600 rounded-lg hover:bg-indigo-500 transition">
                    Ver Proyectos
                </a>
            </div>
        </div>
    </div>
</body>

</html>