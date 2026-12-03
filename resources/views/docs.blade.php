@extends('layouts.app')

@section('title', 'PDF | TuConvertidorDeArchivos')

@section('content')
    <section class="grid gap-6 overflow-hidden rounded-3xl border border-red-950 bg-gradient-to-br from-black via-slate-950 to-red-950 p-6 text-white shadow-xl shadow-red-950/20 sm:grid-cols-[1fr_auto] sm:items-end sm:p-9">
        <div class="flex flex-col gap-4">
            <span class="w-fit rounded-full border border-red-300/20 bg-red-500/10 px-3 py-1 text-xs font-semibold tracking-wide text-red-200">BIBLIOTECA PERSONAL</span>
            <div class="flex flex-col gap-2">
                <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Tus documentos</h1>
                <p class="max-w-xl text-sm leading-6 text-slate-300 sm:text-base">Guarda tus PDF importantes y ábrelos en una pestaña nueva cuando los necesites.</p>
            </div>
        </div>
        <div class="flex items-center gap-3 rounded-2xl border border-red-300/15 bg-red-500/10 px-5 py-4 backdrop-blur">
            <span class="text-3xl font-bold">{{ $docs->count() }}</span>
            <span class="text-sm leading-5 text-red-100">{{ $docs->count() === 1 ? 'documento guardado' : 'documentos guardados' }}</span>
        </div>
    </section>

    <section aria-labelledby="upload-heading" class="grid gap-6 rounded-3xl border border-slate-800 bg-slate-900 p-5 shadow-sm sm:p-7 lg:grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] lg:items-center">
        <div class="flex flex-col gap-2">
            <p class="text-xs font-bold tracking-[0.18em] text-red-400">AÑADE A TU BIBLIOTECA</p>
            <h2 id="upload-heading" class="text-xl font-bold tracking-tight text-white sm:text-2xl">Sube un documento</h2>
            <p class="text-sm leading-6 text-slate-400">Solo se permiten documentos PDF de hasta 10 MB.</p>
        </div>
        <form action="{{ route('docs.store') }}" method="POST" enctype="multipart/form-data" class="grid gap-4 sm:grid-cols-2 sm:items-end">
            @csrf
            <div class="flex flex-col gap-2 sm:col-span-2">
                <label for="title" class="text-sm font-semibold text-slate-200">Título</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" maxlength="255" required placeholder="Por ejemplo: Apuntes de clase" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm placeholder:text-slate-500 focus:border-red-500 focus:outline-2 focus:outline-red-500">
            </div>
            <div class="flex flex-col gap-2 sm:col-span-2">
                <label for="file" class="text-sm font-semibold text-slate-200">Archivo PDF</label>
                <input id="file" type="file" name="file" accept="application/pdf,.pdf" required class="block w-full rounded-xl border border-slate-700 bg-slate-950 text-sm text-slate-300 file:mr-4 file:border-0 file:bg-red-950 file:px-4 file:py-3 file:font-semibold file:text-red-300 hover:file:bg-red-900 focus:outline-2 focus:outline-offset-2 focus:outline-red-500">
            </div>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-red-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-400 sm:col-span-2 sm:justify-self-start">
                Subir documento
            </button>
        </form>
    </section>

    <section aria-labelledby="docs-heading" class="flex flex-col gap-5">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div class="flex flex-col gap-1">
                <p class="text-xs font-bold tracking-[0.18em] text-slate-500">ARCHIVO</p>
                <h2 id="docs-heading" class="text-2xl font-bold tracking-tight text-white">Documentos guardados</h2>
            </div>
            <span class="rounded-full border border-slate-800 bg-slate-900 px-3 py-1.5 text-sm font-medium text-slate-400">{{ $docs->count() }} en total</span>
        </div>

        @if ($docs->isNotEmpty())
            <div class="grid gap-4 md:grid-cols-2">
                @foreach ($docs as $doc)
                    <article class="flex flex-col gap-5 rounded-3xl border border-slate-800 bg-slate-900 p-5 shadow-sm transition hover:border-red-950 hover:shadow-lg hover:shadow-black/20 sm:p-6">
                        <div class="flex items-start gap-4">
                            <span aria-hidden="true" class="flex size-14 shrink-0 items-center justify-center rounded-2xl border border-red-900/60 bg-red-950 text-xs font-black tracking-wide text-red-300">PDF</span>
                            <div class="flex min-w-0 flex-1 flex-col gap-1">
                                <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" rel="noopener" class="break-words text-base font-bold text-white transition hover:text-red-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-500">{{ $doc->title }}</a>
                                <span class="text-xs text-slate-500">PDF · Haz clic en el título para abrir</span>
                            </div>
                        </div>
                        <form action="{{ route('docs.update', $doc) }}" method="POST" enctype="multipart/form-data" class="grid gap-3 border-t border-slate-800 pt-4">
                            @csrf
                            @method('PUT')
                            <div class="flex flex-col gap-2">
                                <label for="title-{{ $doc->id }}" class="text-xs font-semibold uppercase tracking-wide text-slate-400">Título</label>
                                <input id="title-{{ $doc->id }}" type="text" name="title" value="{{ $doc->title }}" maxlength="255" required class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3 py-2.5 text-sm text-white focus:border-red-500 focus:outline-2 focus:outline-red-500">
                            </div>
                            <div class="flex flex-col gap-2">
                                <label for="file-{{ $doc->id }}" class="text-xs font-semibold uppercase tracking-wide text-slate-400">Reemplazar PDF <span class="font-normal normal-case tracking-normal">(opcional)</span></label>
                                <input id="file-{{ $doc->id }}" type="file" name="file" accept="application/pdf,.pdf" class="block w-full rounded-xl border border-slate-700 bg-slate-950 text-xs text-slate-300 file:mr-3 file:border-0 file:bg-slate-800 file:px-3 file:py-2.5 file:font-medium file:text-slate-200 hover:file:bg-slate-700">
                            </div>
                            <div class="pt-1">
                                <button type="submit" class="rounded-xl border border-red-900 bg-red-950 px-4 py-2.5 text-sm font-semibold text-red-300 transition hover:bg-red-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-400">Guardar cambios</button>
                            </div>
                        </form>
                        <form action="{{ route('docs.destroy', $doc) }}" method="POST" class="border-t border-slate-800 pt-3">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm font-semibold text-rose-600 transition hover:text-rose-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rose-600">Eliminar documento</button>
                        </form>
                    </article>
                @endforeach
            </div>
        @else
            <div class="flex flex-col items-center gap-3 rounded-3xl border border-dashed border-slate-700 bg-slate-900 px-6 py-14 text-center">
                <span aria-hidden="true" class="flex size-14 items-center justify-center rounded-2xl border border-red-900/60 bg-red-950 text-xs font-black tracking-wide text-red-300">PDF</span>
                <h3 class="text-lg font-bold text-white">Todavía no hay documentos</h3>
                <p class="max-w-sm text-sm leading-6 text-slate-400">Sube un PDF y aparecerá aquí. Podrás abrirlo, cambiarlo o eliminarlo cuando quieras.</p>
            </div>
        @endif
    </section>
@endsection
