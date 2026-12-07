<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_visiteur_est_renvoye_vers_la_connexion(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_l_ecran_de_connexion_s_affiche(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Connexion')
            ->assertSee('Se connecter');
    }

    public function test_un_compte_valide_ouvre_le_tableau_de_bord(): void
    {
        $user = User::factory()->create(['password' => 'daama2026']);

        $response = $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'daama2026',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_un_mauvais_mot_de_passe_est_refuse_sans_dire_si_le_compte_existe(): void
    {
        $user = User::factory()->create(['password' => 'daama2026']);

        $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'mauvais',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        // Le message ne doit pas révéler l'existence du compte.
        $this->assertSame(
            'Ces identifiants ne correspondent à aucun compte.',
            session('errors')->first('email')
        );
    }

    public function test_la_deconnexion_ferme_la_session(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
