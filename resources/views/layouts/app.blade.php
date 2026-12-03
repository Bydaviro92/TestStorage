<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="theme-color" content="#020617">
        <title>@yield('title', 'TuConvertidorDeArchivos')</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
        <div class="pointer-events-none fixed inset-x-0 top-0 -z-10 h-96 bg-gradient-to-br from-blue-950/60 via-slate-950 to-red-950/20"></div>
        <div class="mx-auto flex min-h-screen w-full max-w-7xl flex-col px-4 sm:px-6 lg:px-8">
            <header class="flex flex-col gap-6 border-b border-slate-800 py-6 sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-3 self-start">
                    <span class="flex size-11 items-center justify-center rounded-2xl bg-blue-600 text-sm font-black text-white shadow-lg shadow-blue-950/50">TC</span>
                    <span>
                        <span class="block text-base font-bold tracking-tight text-white sm:text-lg">TuConvertidorDeArchivos</span>
                        <span class="block text-xs text-slate-400">Tus archivos, en orden</span>
                    </span>
                </a>
                <nav aria-label="Secciones" class="flex w-full rounded-2xl border border-slate-800 bg-slate-900/90 p-1.5 shadow-sm sm:w-auto">
                    <a
                        href="{{ route('home') }}"
                        @class([
                            'flex flex-1 items-center justify-center gap-2 rounded-xl px-3 py-2.5 text-sm font-semibold transition sm:flex-none sm:px-4',
                            'bg-blue-600 text-white shadow-sm' => request()->routeIs('home'),
                            'text-slate-400 hover:bg-slate-800 hover:text-white' => ! request()->routeIs('home'),
                        ])
                        @if (request()->routeIs('home')) aria-current="page" @endif
                    >
                        Inicio
                    </a>
                    <a
                        href="{{ route('photos.index') }}"
                        @class([
                            'flex flex-1 items-center justify-center gap-2 rounded-xl px-3 py-2.5 text-sm font-semibold transition sm:flex-none sm:px-4',
                            'bg-blue-600 text-white shadow-sm' => request()->routeIs('photos.*'),
                            'text-slate-400 hover:bg-slate-800 hover:text-white' => ! request()->routeIs('photos.*'),
                        ])
                        @if (request()->routeIs('photos.*')) aria-current="page" @endif
                    >
                        Fotos
                    </a>
                    <a
                        href="{{ route('docs.index') }}"
                        @class([
                            'flex flex-1 items-center justify-center gap-2 rounded-xl px-3 py-2.5 text-sm font-semibold transition sm:flex-none sm:px-4',
                            'bg-red-600 text-white shadow-sm' => request()->routeIs('docs.*'),
                            'text-slate-400 hover:bg-slate-800 hover:text-white' => ! request()->routeIs('docs.*'),
                        ])
                        @if (request()->routeIs('docs.*')) aria-current="page" @endif
                    >
                        PDF
                    </a>
                </nav>
            </header>

            <main class="flex flex-1 flex-col gap-8 py-8 sm:py-10">
                @if (session('success'))
                    <p role="status" class="rounded-2xl border border-emerald-800 bg-emerald-950 px-5 py-4 text-sm font-medium text-emerald-200 shadow-sm">
                        {{ session('success') }}
                    </p>
                @endif

                @if (session('error'))
                    <p role="alert" class="rounded-2xl border border-red-800 bg-red-950 px-5 py-4 text-sm font-medium text-red-200 shadow-sm">
                        {{ session('error') }}
                    </p>
                @endif

                @if ($errors->any())
                    <div role="alert" class="rounded-2xl border border-amber-800 bg-amber-950 px-5 py-4 text-sm text-amber-100 shadow-sm">
                        <p class="font-semibold">Revisa los datos del formulario:</p>
                        <ul class="mt-2 list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="border-t border-slate-800 py-5 text-center text-xs text-slate-500">
                TuConvertidorDeArchivos · Imágenes y documentos en un mismo lugar.
            </footer>
        </div>
    </body>
</html>
