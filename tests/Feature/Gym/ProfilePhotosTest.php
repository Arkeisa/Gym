<?php

namespace Tests\Feature\Gym;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfilePhotosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    private function createMember(): User
    {
        $user = User::factory()->create();
        $user->assignRole('member');
        return $user;
    }

    public function test_member_can_view_photos_page(): void
    {
        $user = $this->createMember();
        $response = $this->actingAs($user)->get(route('member.profile.photos'));
        $response->assertOk();
    }

    public function test_guest_cannot_view_photos_page(): void
    {
        $response = $this->get(route('member.profile.photos'));
        $response->assertRedirect();
    }

    public function test_member_can_upload_progress_photo(): void
    {
        Storage::fake('public');
        $user = $this->createMember();

        $file = UploadedFile::fake()->create('photo.jpg', 100, 'image/jpeg');

        $response = $this->actingAs($user)->post(route('member.profile.photos.store'), [
            'image' => $file,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('user_photos', [
            'user_id' => $user->id,
            'type' => 'progress',
        ]);
    }

    public function test_member_can_upload_with_metadata(): void
    {
        Storage::fake('public');
        $user = $this->createMember();

        $file = UploadedFile::fake()->create('photo.jpg', 100, 'image/jpeg');

        $response = $this->actingAs($user)->post(route('member.profile.photos.store'), [
            'image' => $file,
            'notes' => 'Progress update',
            'weight' => 75.5,
            'body_fat' => 15.2,
        ]);

        $response->assertRedirect();
        $photo = \App\Models\UserPhoto::where('user_id', $user->id)->first();
        $this->assertNotNull($photo);
    }

    public function test_member_can_update_profile(): void
    {
        $user = $this->createMember();

        $response = $this->actingAs($user)->put(route('member.profile.update'), [
            'name' => 'Updated Name',
            'email' => $user->email,
            'lastname' => 'Updated Lastname',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'lastname' => 'Updated Lastname',
        ]);
    }

    public function test_member_can_view_profile_edit_page(): void
    {
        $user = $this->createMember();
        $response = $this->actingAs($user)->get(route('member.profile.edit'));
        $response->assertOk();
    }

    public function test_guest_cannot_upload_photos(): void
    {
        $file = UploadedFile::fake()->create('photo.jpg', 100, 'image/jpeg');
        $response = $this->post(route('member.profile.photos.store'), [
            'image' => $file,
        ]);
        $response->assertRedirect();
    }

    public function test_upload_requires_image_field(): void
    {
        $user = $this->createMember();
        $response = $this->actingAs($user)->post(route('member.profile.photos.store'), []);
        $response->assertSessionHasErrors('image');
    }
}
