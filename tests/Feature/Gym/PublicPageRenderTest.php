<?php

namespace Tests\Feature\Gym;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPageRenderTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_without_error(): void
    {
        $response = $this->get('/');
        $response->assertOk();
    }

    public function test_about_page_renders_without_error(): void
    {
        $response = $this->get(route('about'));
        $response->assertOk();
    }

    public function test_login_page_renders_without_error(): void
    {
        $response = $this->get(route('login'));
        $response->assertOk();
    }

    public function test_register_page_renders_without_error(): void
    {
        $response = $this->get(route('register'));
        $response->assertOk();
    }

    public function test_forgot_password_page_renders_without_error(): void
    {
        $response = $this->get(route('password.request'));
        $response->assertOk();
    }

    public function test_terms_page_renders_without_error(): void
    {
        $response = $this->get(route('terms'));
        $response->assertOk();
    }

    public function test_laws_page_renders_without_error(): void
    {
        $response = $this->get(route('laws'));
        $response->assertOk();
    }

    public function test_aboutus_page_renders_without_error(): void
    {
        $response = $this->get(route('aboutus'));
        $response->assertOk();
    }

    public function test_payment_page_renders_without_error(): void
    {
        $response = $this->get(route('payment'));
        $response->assertOk();
    }

    public function test_contact_page_renders_without_error(): void
    {
        $response = $this->get(route('contact'));
        $response->assertOk();
    }

    public function test_404_page_renders_for_nonexistent_route(): void
    {
        $response = $this->get('/nonexistent-page-12345');
        $response->assertStatus(404);
    }
}
