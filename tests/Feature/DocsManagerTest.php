<?php

use App\Models\Doc;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

pest()->use(RefreshDatabase::class);

test('the document manager shows an empty state when there are no documents', function () {
    $this->get(route('docs.index'))
        ->assertOk()
        ->assertSeeText('Todavía no hay documentos');
});

test('a pdf can be uploaded with a title', function () {
    Storage::fake('public');

    $response = $this->post(route('docs.store'), [
        'title' => 'Manual de usuario',
        'file' => UploadedFile::fake()->createWithContent('manual.pdf', "%PDF-1.4\ncontenido del documento\n%%EOF"),
    ]);

    $response->assertRedirect(route('docs.index'))
        ->assertSessionHas('success', 'El documento se subió correctamente.');

    $doc = Doc::query()->firstOrFail();

    expect($doc->title)->toBe('Manual de usuario')
        ->and($doc->file_path)->toStartWith('docs/');

    Storage::disk('public')->assertExists($doc->file_path);
});

test('a document requires a title and a pdf', function () {
    Storage::fake('public');

    $response = $this->post(route('docs.store'));

    $response->assertInvalid(['title', 'file']);
    $this->assertDatabaseCount('docs', 0);
    Storage::disk('public')->assertEmpty();
});

test('non-pdf files cannot be uploaded as documents', function () {
    Storage::fake('public');

    $response = $this->post(route('docs.store'), [
        'title' => 'Notas',
        'file' => UploadedFile::fake()->createWithContent('notes.txt', 'not a pdf'),
    ]);

    $response->assertInvalid(['file']);
    $this->assertDatabaseCount('docs', 0);
    Storage::disk('public')->assertEmpty();
});

test('pdf files larger than ten megabytes are rejected', function () {
    Storage::fake('public');

    $response = $this->post(route('docs.store'), [
        'title' => 'Documento grande',
        'file' => UploadedFile::fake()->createWithContent(
            'large.pdf',
            "%PDF-1.4\n".str_repeat('0', 10 * 1024 * 1024),
        ),
    ]);

    $response->assertInvalid(['file']);
    $this->assertDatabaseCount('docs', 0);
    Storage::disk('public')->assertEmpty();
});

test('a document title can be updated without replacing its file', function () {
    Storage::fake('public');
    Storage::disk('public')->put('docs/original.pdf', '%PDF-1.4');
    $doc = Doc::create([
        'title' => 'Before',
        'file_path' => 'docs/original.pdf',
    ]);

    $response = $this->put(route('docs.update', $doc), [
        'title' => 'After',
    ]);

    $response->assertRedirect(route('docs.index'))
        ->assertSessionHas('success', 'El documento se actualizó correctamente.');

    expect($doc->refresh()->title)->toBe('After');
    Storage::disk('public')->assertExists('docs/original.pdf');
});

test('a document can be replaced and its previous file is deleted', function () {
    Storage::fake('public');
    Storage::disk('public')->put('docs/original.pdf', '%PDF-1.4 old');
    $doc = Doc::create([
        'title' => 'Before',
        'file_path' => 'docs/original.pdf',
    ]);

    $response = $this->put(route('docs.update', $doc), [
        'title' => 'After',
        'file' => UploadedFile::fake()->createWithContent('replacement.pdf', "%PDF-1.4\nnuevo documento\n%%EOF"),
    ]);

    $response->assertRedirect(route('docs.index'))
        ->assertSessionHas('success', 'El documento se actualizó correctamente.');

    Storage::disk('public')->assertMissing('docs/original.pdf');
    Storage::disk('public')->assertExists($doc->refresh()->file_path);
    expect($doc->title)->toBe('After');
});

test('a document link opens the pdf in a new tab', function () {
    Storage::fake('public');
    $doc = Doc::create([
        'title' => 'Manual visible',
        'file_path' => 'docs/manual.pdf',
    ]);

    $this->get(route('docs.index'))
        ->assertOk()
        ->assertSee('target="_blank"', false)
        ->assertSee('rel="noopener"', false)
        ->assertSee(asset('storage/'.$doc->file_path), false)
        ->assertSeeText('Manual visible');
});

test('deleting a document removes its record and file', function () {
    Storage::fake('public');
    Storage::disk('public')->put('docs/to-delete.pdf', '%PDF-1.4');
    $doc = Doc::create([
        'title' => 'To delete',
        'file_path' => 'docs/to-delete.pdf',
    ]);

    $response = $this->delete(route('docs.destroy', $doc));

    $response->assertRedirect(route('docs.index'))
        ->assertSessionHas('success', 'El documento se eliminó correctamente.');
    $this->assertDatabaseMissing('docs', ['id' => $doc->id]);
    Storage::disk('public')->assertMissing('docs/to-delete.pdf');
});
