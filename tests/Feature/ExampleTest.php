<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_racine_renvoie_vers_l_application(): void
    {
        $this->get('/')->assertRedirect(route('dashboard'));
    }
}
