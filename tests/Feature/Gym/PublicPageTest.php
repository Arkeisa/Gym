<?php

namespace Tests\Feature\Gym;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads(): void
    {
        $this->get(route('home'))->assertOk();
    }

    public function test_about_page_loads(): void
    {
        $this->get(route('about'))->assertOk();
    }


}
