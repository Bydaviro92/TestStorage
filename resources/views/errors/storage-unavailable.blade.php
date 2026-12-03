@extends('layouts.app')

@section('title', 'Error temporal | Nube')

@section('content')
    <section class="flex flex-col items-center gap-4 rounded-3xl border border-slate-800 bg-slate-900 px-6 py-14 text-center shadow-sm">
        <span aria-hidden="true" class="flex size-14 items-center justify-center rounded-2xl bg-amber-950 text-2xl font-bold text-amber-300">!</span>
        <h1 class="text-2xl font-bold tracking-tight text-white">No pudimos cargar tus archivos</h1>
        <p class="max-w-md text-sm leading-6 text-slate-400">Ha ocurrido un problema temporal al consultar el almacenamiento. Vuelve a intentarlo en unos instantes.</p>
        <a href="{{ route('photos.index') }}" class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-400">Volver a fotos</a>
    </section>
@endsection
