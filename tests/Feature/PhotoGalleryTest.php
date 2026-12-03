<?php

use App\Models\Photo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

pest()->use(RefreshDatabase::class);

test('the gallery shows an empty state when there are no photos', function () {
    $response = $this->get(route('photos.index'));

    $response->assertOk()->assertSeeText('Tu galería está lista para empezar');
});

test('a photo can be uploaded with a title', function () {
    Storage::fake('public');

    $response = $this->post(route('photos.store'), [
        'image' => UploadedFile::fake()->image('sunset.jpg'),
        'title' => 'Golden hour',
    ]);

    $response->assertRedirect(route('photos.index'))
        ->assertSessionHas('success', 'La imagen se subió correctamente.');

    $photo = Photo::query()->firstOrFail();

    expect($photo->title)->toBe('Golden hour')
        ->and($photo->image_path)->toStartWith('photos/');

    Storage::disk('public')->assertExists($photo->image_path);
    $this->get(route('photos.index'))->assertOk()->assertSee('Golden hour');
});

test('a photo requires a title and an image', function () {
    Storage::fake('public');

    $response = $this->post(route('photos.store'));

    $response->assertInvalid(['title', 'image']);
    $this->assertDatabaseCount('photos', 0);
    Storage::disk('public')->assertEmpty();
});

test('invalid photo uploads return an error without saving a photo', function () {
    Storage::fake('public');

    $response = $this->post(route('photos.store'), [
        'title' => 'Notes',
        'image' => UploadedFile::fake()->createWithContent('notes.txt', 'not an image'),
    ]);

    $response->assertInvalid(['image']);
    $this->assertDatabaseCount('photos', 0);
    Storage::disk('public')->assertEmpty();
});

test('photos larger than two megabytes are rejected', function () {
    Storage::fake('public');

    $response = $this->post(route('photos.store'), [
        'title' => 'Large photo',
        'image' => UploadedFile::fake()->image('large.jpg')->size(2049),
    ]);

    $response->assertInvalid(['image']);
    $this->assertDatabaseCount('photos', 0);
    Storage::disk('public')->assertEmpty();
});

test('a photo title can be updated without replacing its image', function () {
    Storage::fake('public');
    Storage::disk('public')->put('photos/original.jpg', 'image contents');
    $photo = Photo::create([
        'image_path' => 'photos/original.jpg',
        'title' => 'Before',
    ]);

    $response = $this->put(route('photos.update', $photo), [
        'title' => 'After',
    ]);

    $response->assertRedirect(route('photos.index'))
        ->assertSessionHas('success', 'La imagen se actualizó correctamente.');

    expect($photo->refresh()->title)->toBe('After');
    Storage::disk('public')->assertExists('photos/original.jpg');
});

test('a photo can be replaced and the previous image is deleted', function () {
    Storage::fake('public');
    Storage::disk('public')->put('photos/original.jpg', 'old image');
    $photo = Photo::create([
        'image_path' => 'photos/original.jpg',
        'title' => 'Before',
    ]);

    $response = $this->put(route('photos.update', $photo), [
        'title' => 'After',
        'image' => UploadedFile::fake()->image('replacement.jpg'),
    ]);

    $response->assertRedirect(route('photos.index'))
        ->assertSessionHas('success', 'La imagen se actualizó correctamente.');

    Storage::disk('public')->assertMissing('photos/original.jpg');
    Storage::disk('public')->assertExists($photo->refresh()->image_path);
    expect($photo->title)->toBe('After');
});

test('deleting a photo removes its record and image', function () {
    Storage::fake('public');
    Storage::disk('public')->put('photos/to-delete.jpg', 'image contents');
    $photo = Photo::create([
        'image_path' => 'photos/to-delete.jpg',
        'title' => 'To delete',
    ]);

    $response = $this->delete(route('photos.destroy', $photo));

    $response->assertRedirect(route('photos.index'))
        ->assertSessionHas('success', 'La imagen se eliminó correctamente.');
    $this->assertDatabaseMissing('photos', ['id' => $photo->id]);
    Storage::disk('public')->assertMissing('photos/to-delete.jpg');
});
