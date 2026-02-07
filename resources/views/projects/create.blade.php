<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Proyecto</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<a href="{{ route('proyectos.index') }}" class="text-gray-500 hover:text-gray-700">
    ← Volver al dashboard
</a>

<body class="bg-gray-100 p-10">
    <div class="w-full max-w-sm md:max-w-md mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">Nuevo Proyecto</h1>

        <form action="{{ route('proyectos.store') }}" method="POST">

            @csrf

            <div class="mb-4">
                <label class="block text-gray-700">Nombre del Proyecto</label>
                <input type="text" name="title" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Descripción</label>
                <textarea name="description" class="w-full border p-2 rounded" required></textarea>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-500">
                Guardar
            </button>
        </form>
    </div>
</body>

</html>