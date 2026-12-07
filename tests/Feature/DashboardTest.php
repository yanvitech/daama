<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Money;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_le_tableau_de_bord_affiche_les_sections_attendues(): void
    {
        $user = User::factory()->create(['name' => 'Patron Test']);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Aujourd’hui')
            ->assertSee('Dernières livraisons')
            ->assertSee('Créances en cours')
            ->assertSee('À surveiller')
            ->assertSee('Chez Adjovi')
            ->assertSee('Buvette Le Palmier');
    }

    public function test_les_montants_sortent_au_format_fcfa_avec_espace_insecable(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertSee(Money::amount(184500), escape: false)
            ->assertSee(Money::CURRENCY);
    }

    public function test_la_navigation_mobile_et_laterale_est_presente(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertSee('Navigation principale')
            ->assertSee('Navigation mobile')
            ->assertSee('Tableau de bord');
    }

    public function test_le_lien_du_systeme_de_design_n_est_pas_dans_l_application(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertDontSee('/dev/theme');
    }
}
