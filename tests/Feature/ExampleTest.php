<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the home page lets visitors choose a file section', function () {
    $this->get('/')
        ->assertOk()
        ->assertSeeText('TuConvertidorDeArchivos')
        ->assertSeeText('Subir fotos')
        ->assertSeeText('Subir documentos')
        ->assertSee(route('photos.index'), false)
        ->assertSee(route('docs.index'), false);
});
