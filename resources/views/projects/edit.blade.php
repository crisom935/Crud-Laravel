<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Proyecto</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<a href="{{ route('proyectos.index') }}" class="text-gray-500 hover:text-gray-700">
    ← Volver al dashboard
</a>

<body class="bg-gray-100 p-10">
    <div class="w-full max-w-sm md:max-w-md mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4 text-indigo-600">Editar Proyecto</h1>

        <form action="{{ route('proyectos.update', $project->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700">Nombre del Proyecto</label>
                <input type="text" name="title" value="{{ $project->title }}" class="w-full border p-2 rounded"
                    required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Descripción</label>
                <textarea name="description" class="w-full border p-2 rounded"
                    required>{{ $project->description }}</textarea>
            </div>

            <div class="flex justify-between">
                <a href="{{ route('proyectos.index') }}" class="text-gray-500 hover:underline py-2">Cancelar</a>
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-500">
                    Actualizar
                </button>
            </div>
        </form>
    </div>
</body>

</html>