<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Proyectos</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<a href="{{ route('home') }}" class="text-gray-500 hover:text-gray-700">
    ← Volver al Inicio
</a>

<body class="bg-gray-100 p-10">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Mis Proyectos</h1>
            <a href="{{ route('proyectos.create') }}"
                class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-500">
                + Nuevo Proyecto
            </a>
        </div>
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">¡Excelente!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($projects as $project)
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                    <h2 class="text-xl font-bold text-indigo-600">{{ $project->title }}</h2>
                    <p class="text-gray-600 mt-2">{{ $project->description }}</p>
                    <div class="mt-4 flex gap-2">
                        <a href="{{ route('proyectos.edit', $project->id) }}" class="text-indigo-600 font-bold">
                            Editar
                        </a>

                        <form action="{{ route('proyectos.destroy', $project->id) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="text-red-600 font-bold hover:text-red-800 ml-2">
                                Eliminar
                            </button>
                        </form>
                    </div>
                    <div class="mt-4 text-sm text-gray-400">
                        Creado hace: {{ $project->created_at->diffForHumans() }}
                    </div>
                </div>
            @endforeach

            @if ($projects->isEmpty())
                <p class="text-center text-gray-500">Aún no hay proyectos registrados.</p>
            @endif
        </div>
    </div>
</body>

</html>