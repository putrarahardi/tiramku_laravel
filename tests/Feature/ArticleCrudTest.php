<?php

use App\Models\User;
use App\Models\Article;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('allows authenticated admin to view articles listing', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    
    $response = $this->actingAs($admin)
        ->get(route('articles.index'));
        
    $response->assertStatus(200)
        ->assertViewIs('admin.articles.index');
});

it('prevents guests from viewing articles listing', function () {
    $response = $this->get(route('articles.index'));
    
    $response->assertRedirect(route('login'));
});

it('allows admin to create an article with an image', function () {
    Storage::fake('public');
    
    $admin = User::factory()->create(['role' => 'admin']);
    $image = UploadedFile::fake()->image('cover.jpg');
    
    $response = $this->actingAs($admin)
        ->post(route('articles.store'), [
            'title' => 'Cara Budidaya Jamur Tiram',
            'content' => 'Langkah pertama adalah menyiapkan kumbung yang ideal...',
            'image' => $image,
        ]);
        
    $response->assertRedirect(route('articles.index'));
    
    $this->assertDatabaseHas('articles', [
        'title' => 'Cara Budidaya Jamur Tiram',
        'content' => 'Langkah pertama adalah menyiapkan kumbung yang ideal...',
    ]);
    
    $article = Article::first();
    $rawImage = $article->getRawOriginal('image');
    
    // Check file is uploaded correctly
    Storage::disk('public')->assertExists($rawImage);
});

it('allows admin to update an article', function () {
    Storage::fake('public');
    
    $admin = User::factory()->create(['role' => 'admin']);
    $article = Article::create([
        'title' => 'Judul Lama',
        'content' => 'Konten lama',
    ]);
    
    $response = $this->actingAs($admin)
        ->put(route('articles.update', $article), [
            'title' => 'Judul Baru',
            'content' => 'Konten baru',
        ]);
        
    $response->assertRedirect(route('articles.index'));
    
    $this->assertDatabaseHas('articles', [
        'id' => $article->id,
        'title' => 'Judul Baru',
        'content' => 'Konten baru',
    ]);
});

it('retains the existing image when updating an article without uploading a new image', function () {
    Storage::fake('public');
    
    $admin = User::factory()->create(['role' => 'admin']);
    $article = Article::create([
        'title' => 'Artikel Menarik',
        'content' => 'Konten edukatif jamur tiram.',
        'image' => 'articles/existing_cover.jpg',
    ]);
    
    $response = $this->actingAs($admin)
        ->put(route('articles.update', $article), [
            'title' => 'Artikel Menarik Diperbarui',
            'content' => 'Konten edukatif jamur tiram yang diperbarui.',
        ]);
        
    $response->assertRedirect(route('articles.index'));
    
    $this->assertDatabaseHas('articles', [
        'id' => $article->id,
        'title' => 'Artikel Menarik Diperbarui',
        'image' => 'articles/existing_cover.jpg',
    ]);
});

it('allows admin to delete an article and cleans up its image', function () {
    Storage::fake('public');
    
    $admin = User::factory()->create(['role' => 'admin']);
    $imagePath = 'articles/test_image.jpg';
    Storage::disk('public')->put($imagePath, 'dummy data');
    
    $article = Article::create([
        'title' => 'Artikel Mau Dihapus',
        'content' => 'Konten hapus',
        'image' => $imagePath,
    ]);
    
    $response = $this->actingAs($admin)
        ->delete(route('articles.destroy', $article));
        
    $response->assertRedirect(route('articles.index'));
    
    $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    Storage::disk('public')->assertMissing($imagePath);
});

it('returns full image url in api', function () {
    $article = Article::create([
        'title' => 'Edukasi Test',
        'content' => 'Testing API',
        'image' => 'articles/dummy_image.jpg',
    ]);
    
    $response = $this->get('/api/articles');
    
    $response->assertStatus(200);
    
    $data = $response->json('data');
    $this->assertCount(1, $data);
    $this->assertEquals(asset('storage/articles/dummy_image.jpg'), $data[0]['image']);
});

it('redirects back with an error when a PostTooLargeException is thrown', function () {
    $exception = new \Illuminate\Http\Exceptions\PostTooLargeException();
    
    $handler = app(\Illuminate\Contracts\Debug\ExceptionHandler::class);
    $request = \Illuminate\Http\Request::create(route('articles.store'), 'POST');
    // Set a session mock on the request so the redirect back and errors works
    $request->setLaravelSession(app('session')->driver());
    
    $response = $handler->render($request, $exception);
    
    expect($response->getStatusCode())->toBe(302);
    expect($response->getSession()->get('errors')->first('image'))->toContain('Ukuran file/gambar yang diunggah terlalu besar');
});
