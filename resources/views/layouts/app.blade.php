<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Biblioteca')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-slate-800 text-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="{{ route('libros.index') }}" class="text-lg font-bold tracking-wide">Biblioteca</a>
            <div class="space-x-4 text-sm font-medium">
                <a href="{{ route('libros.index') }}"
                   class="hover:text-sky-300 {{ request()->routeIs('libros.*') ? 'text-sky-400' : '' }}">
                    Libros
                </a>
                <a href="{{ route('categorias.index') }}"
                   class="hover:text-sky-300 {{ request()->routeIs('categorias.*') ? 'text-sky-400' : '' }}">
                    Categorías
                </a>
                <a href="{{ route('autores.index') }}"
                   class="hover:text-sky-300 {{ request()->routeIs('autores.*') ? 'text-sky-400' : '' }}">
                    Autores
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-8">

        @if (session('exito'))
            <div class="mb-6 rounded-lg bg-green-100 border border-green-300 text-green-800 px-4 py-3 text-sm">
                {{ session('exito') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-red-100 border border-red-300 text-red-800 px-4 py-3 text-sm">
                <p class="font-semibold mb-1">Corrige los siguientes errores:</p>
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('contenido')
    </main>

</body>
</html>
