<?php

use App\Models\User;
use App\Models\Banner;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('allows authenticated admin to view banners listing', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    
    $response = $this->actingAs($admin)
        ->get(route('banners.index'));
        
    $response->assertStatus(200)
        ->assertViewIs('admin.banners.index');
});

it('prevents guests from viewing banners listing', function () {
    $response = $this->get(route('banners.index'));
    
    $response->assertRedirect(route('login'));
});

it('allows admin to upload a banner image', function () {
    Storage::fake('public');
    
    $admin = User::factory()->create(['role' => 'admin']);
    $image = UploadedFile::fake()->image('banner1.jpg');
    
    $response = $this->actingAs($admin)
        ->post(route('banners.store'), [
            'image' => $image,
        ]);
        
    $response->assertRedirect(route('banners.index'));
    
    $this->assertDatabaseCount('banners', 1);
    
    $banner = Banner::first();
    $rawImage = $banner->getRawOriginal('image');
    
    // Check file is uploaded correctly
    Storage::disk('public')->assertExists($rawImage);
});

it('allows admin to delete a banner and cleans up its image file', function () {
    Storage::fake('public');
    
    $admin = User::factory()->create(['role' => 'admin']);
    $imagePath = 'banners/test_banner.jpg';
    Storage::disk('public')->put($imagePath, 'dummy data');
    
    $banner = Banner::create([
        'image' => $imagePath,
    ]);
    
    $response = $this->actingAs($admin)
        ->delete(route('banners.destroy', $banner));
        
    $response->assertRedirect(route('banners.index'));
    
    $this->assertDatabaseMissing('banners', ['id' => $banner->id]);
    Storage::disk('public')->assertMissing($imagePath);
});

it('returns full banner image url in api', function () {
    $banner = Banner::create([
        'image' => 'banners/dummy_banner.jpg',
    ]);
    
    $response = $this->get('/api/banners');
    
    $response->assertStatus(200);
    
    $data = $response->json('data');
    $this->assertCount(1, $data);
    $this->assertEquals(asset('storage/banners/dummy_banner.jpg'), $data[0]['image']);
});
