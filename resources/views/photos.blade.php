@extends('layouts.app')

@section('title', 'Fotos | TuConvertidorDeArchivos')

@section('content')
    <section class="grid gap-6 overflow-hidden rounded-3xl border border-blue-900/60 bg-gradient-to-br from-black via-slate-950 to-blue-950 p-6 text-white shadow-xl shadow-blue-950/30 sm:grid-cols-[1fr_auto] sm:items-end sm:p-9">
        <div class="flex flex-col gap-4">
            <span class="w-fit rounded-full border border-blue-300/20 bg-blue-400/10 px-3 py-1 text-xs font-semibold tracking-wide text-blue-200">TU ESPACIO PERSONAL</span>
            <div class="flex flex-col gap-2">
                <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Galería de fotos</h1>
                <p class="max-w-xl text-sm leading-6 text-slate-300 sm:text-base">Guarda tus momentos favoritos, ponles nombre y cambia la imagen cuando quieras.</p>
            </div>
        </div>
        <div class="flex items-center gap-3 rounded-2xl border border-blue-300/15 bg-blue-400/10 px-5 py-4 backdrop-blur">
            <span class="text-3xl font-bold">{{ $photos->count() }}</span>
            <span class="text-sm leading-5 text-blue-100">{{ $photos->count() === 1 ? 'foto guardada' : 'fotos guardadas' }}</span>
        </div>
    </section>

    <section aria-labelledby="upload-heading" class="grid gap-6 rounded-3xl border border-slate-800 bg-slate-900 p-5 shadow-sm sm:p-7 lg:grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] lg:items-center">
        <div class="flex flex-col gap-2">
            <p class="text-xs font-bold tracking-[0.18em] text-blue-400">EMPIEZA AQUÍ</p>
            <h2 id="upload-heading" class="text-xl font-bold tracking-tight text-white sm:text-2xl">Añade una foto</h2>
            <p class="text-sm leading-6 text-slate-400">Elige una imagen y dale un título para encontrarla fácilmente.</p>
        </div>
        <form action="{{ route('photos.store') }}" method="POST" enctype="multipart/form-data" class="grid gap-4 sm:grid-cols-2 sm:items-end">
            @csrf
            <div class="flex flex-col gap-2 sm:col-span-2">
                <label for="title" class="text-sm font-semibold text-slate-200">Título</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" maxlength="255" required placeholder="Por ejemplo: Atardecer en la playa" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-white shadow-sm placeholder:text-slate-500 focus:border-blue-500 focus:outline-2 focus:outline-blue-500">
            </div>
            <div class="flex flex-col gap-2 sm:col-span-2">
                <label for="image" class="text-sm font-semibold text-slate-200">Archivo de imagen</label>
                <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp" required class="block w-full rounded-xl border border-slate-700 bg-slate-950 text-sm text-slate-300 file:mr-4 file:border-0 file:bg-blue-950 file:px-4 file:py-3 file:font-semibold file:text-blue-300 hover:file:bg-blue-900 focus:outline-2 focus:outline-offset-2 focus:outline-blue-500">
                <span class="text-xs text-slate-500">JPG, PNG, GIF o WebP. Máximo 2 MB.</span>
            </div>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-400 sm:col-span-2 sm:justify-self-start">
                <span aria-hidden="true">+</span>
                Subir foto
            </button>
        </form>
    </section>

    <section aria-labelledby="gallery-heading" class="flex flex-col gap-5">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div class="flex flex-col gap-1">
                <p class="text-xs font-bold tracking-[0.18em] text-slate-500">TU COLECCIÓN</p>
                <h2 id="gallery-heading" class="text-2xl font-bold tracking-tight text-white">Tus fotos</h2>
            </div>
            <span class="rounded-full border border-slate-800 bg-slate-900 px-3 py-1.5 text-sm font-medium text-slate-400">{{ $photos->count() }} en total</span>
        </div>

        @if ($photos->isNotEmpty())
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($photos as $photo)
                    <article class="group overflow-hidden rounded-3xl border border-slate-800 bg-slate-900 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-blue-900 hover:shadow-lg hover:shadow-black/20">
                        @if ($photo->image_path)
                            <img src="{{ asset('storage/' . $photo->image_path) }}" alt="{{ $photo->title }}" class="aspect-[4/3] w-full bg-slate-100 object-cover transition duration-300 group-hover:scale-[1.02]" loading="lazy">
                        @else
                            <div class="flex aspect-[4/3] items-center justify-center bg-slate-950 text-sm text-slate-500">Imagen no disponible</div>
                        @endif
                        <div class="flex flex-col gap-4 p-5">
                            <form action="{{ route('photos.update', $photo) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-3">
                                @csrf
                                @method('PUT')
                                <div class="flex flex-col gap-2">
                                    <label for="title-{{ $photo->id }}" class="text-xs font-semibold uppercase tracking-wide text-slate-400">Título</label>
                                    <input id="title-{{ $photo->id }}" type="text" name="title" value="{{ $photo->title }}" maxlength="255" required class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3 py-2.5 text-sm text-white focus:border-blue-500 focus:outline-2 focus:outline-blue-500">
                                </div>
                                <div class="flex flex-col gap-2">
                                    <label for="image-{{ $photo->id }}" class="text-xs font-semibold uppercase tracking-wide text-slate-400">Reemplazar imagen <span class="font-normal normal-case tracking-normal">(opcional)</span></label>
                                    <input id="image-{{ $photo->id }}" type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp" class="block w-full rounded-xl border border-slate-700 bg-slate-950 text-xs text-slate-300 file:mr-3 file:border-0 file:bg-slate-800 file:px-3 file:py-2.5 file:font-medium file:text-slate-200 hover:file:bg-slate-700">
                                </div>
                                <button type="submit" class="rounded-xl border border-blue-800 bg-blue-950 px-4 py-2.5 text-sm font-semibold text-blue-300 transition hover:bg-blue-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-400">Guardar cambios</button>
                            </form>
                            <form action="{{ route('photos.destroy', $photo) }}" method="POST" class="border-t border-slate-800 pt-3">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm font-semibold text-rose-600 transition hover:text-rose-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rose-600">Eliminar foto</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="flex flex-col items-center gap-3 rounded-3xl border border-dashed border-slate-700 bg-slate-900 px-6 py-14 text-center">
                <span aria-hidden="true" class="flex size-14 items-center justify-center rounded-2xl bg-blue-950 text-sm font-black text-blue-300">IMG</span>
                <h3 class="text-lg font-bold text-white">Tu galería está lista para empezar</h3>
                <p class="max-w-sm text-sm leading-6 text-slate-400">Cuando subas tu primera imagen, aparecerá aquí para que puedas verla y administrarla.</p>
            </div>
        @endif
    </section>
@endsection
