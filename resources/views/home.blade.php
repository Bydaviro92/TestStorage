@extends('layouts.app')

@section('title', 'TuConvertidorDeArchivos')

@section('content')
    <section class="relative overflow-hidden rounded-[2rem] border border-slate-800 bg-gradient-to-br from-slate-900 via-slate-950 to-blue-950 p-7 shadow-2xl shadow-black/30 sm:p-12">
        <div aria-hidden="true" class="pointer-events-none absolute -right-20 -top-24 size-72 rounded-full bg-blue-500/10 blur-3xl"></div>
        <div class="relative flex max-w-3xl flex-col gap-5">
            <span class="w-fit rounded-full border border-blue-400/20 bg-blue-400/10 px-3 py-1 text-xs font-bold tracking-[0.18em] text-blue-300">BIENVENIDO</span>
            <h1 class="text-4xl font-black tracking-tight text-white sm:text-6xl">Tus archivos.<br><span class="text-blue-400">Tu espacio.</span></h1>
            <p class="max-w-2xl text-base leading-7 text-slate-300 sm:text-lg">Elige qué quieres guardar y administra tus imágenes y documentos PDF desde un solo lugar.</p>
        </div>
    </section>

    <section aria-labelledby="choose-heading" class="flex flex-col gap-5">
        <div class="flex flex-col gap-2">
            <p class="text-xs font-bold tracking-[0.18em] text-slate-500">EMPIEZA AQUÍ</p>
            <h2 id="choose-heading" class="text-2xl font-bold tracking-tight text-white sm:text-3xl">¿Qué quieres subir?</h2>
        </div>

        <div class="grid gap-5 md:grid-cols-2">
            <a href="{{ route('photos.index') }}" class="group flex min-h-64 flex-col justify-between gap-8 rounded-3xl border border-blue-900/70 bg-gradient-to-br from-blue-950 to-slate-900 p-6 shadow-lg shadow-blue-950/20 transition hover:-translate-y-1 hover:border-blue-500/60 hover:shadow-xl hover:shadow-blue-950/30 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-400 sm:p-8">
                <div class="flex items-start justify-between gap-4">
                    <span aria-hidden="true" class="flex size-14 items-center justify-center rounded-2xl border border-blue-400/20 bg-blue-500/10 text-sm font-black text-blue-300">IMG</span>
                    <span aria-hidden="true" class="text-2xl text-blue-300 transition group-hover:translate-x-1">→</span>
                </div>
                <div class="flex flex-col gap-2">
                    <h3 class="text-2xl font-bold text-white">Subir fotos</h3>
                    <p class="max-w-sm text-sm leading-6 text-slate-400">Guarda imágenes, ponles título y reemplázalas o elimínalas cuando quieras.</p>
                </div>
            </a>

            <a href="{{ route('docs.index') }}" class="group flex min-h-64 flex-col justify-between gap-8 rounded-3xl border border-red-950 bg-gradient-to-br from-red-950/80 to-slate-900 p-6 shadow-lg shadow-red-950/10 transition hover:-translate-y-1 hover:border-red-500/50 hover:shadow-xl hover:shadow-red-950/20 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-red-400 sm:p-8">
                <div class="flex items-start justify-between gap-4">
                    <span aria-hidden="true" class="flex size-14 items-center justify-center rounded-2xl border border-red-400/20 bg-red-500/10 text-xs font-black tracking-wide text-red-300">PDF</span>
                    <span aria-hidden="true" class="text-2xl text-red-300 transition group-hover:translate-x-1">→</span>
                </div>
                <div class="flex flex-col gap-2">
                    <h3 class="text-2xl font-bold text-white">Subir documentos</h3>
                    <p class="max-w-sm text-sm leading-6 text-slate-400">Organiza tus PDF, ábrelos en otra pestaña y mantén tus archivos al día.</p>
                </div>
            </a>
        </div>
    </section>
@endsection
