<?php

namespace Tests\Feature;

use App\Models\Envelope;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnvelopeWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_guest_can_save_an_envelope_without_viewing_private_records(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Nama tamu')
            ->assertSee('Kategori tamu')
            ->assertSee('Orang Tua Istri')
            ->assertSee('Jumlah uang')
            ->assertSee('placeholder="Contoh: 500.000"', false)
            ->assertSee(route('login'));

        $response = $this->post(route('envelopes.store'), [
            'guest_name' => 'Tamu Undangan',
            'guest_category' => 'orang_tua_istri',
            'amount' => '1.250.000',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('success');
        $response->assertDontSee('Tamu Undangan');
        $this->assertDatabaseHas('envelopes', [
            'guest_name' => 'Tamu Undangan',
            'guest_category' => 'orang_tua_istri',
            'amount' => 1250000,
        ]);
    }

    public function test_envelope_input_rejects_invalid_amounts(): void
    {
        $response = $this->from(route('home'))->post(route('envelopes.store'), [
            'guest_name' => 'Tamu Undangan',
            'guest_category' => 'kategori_tidak_valid',
            'amount' => '500.00',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHasErrors(['amount', 'guest_category']);
        $this->assertDatabaseCount('envelopes', 0);
    }

    public function test_only_an_authenticated_admin_can_view_the_total_and_guest_records(): void
    {
        Envelope::create([
            'guest_name' => 'Tamu Rahasia',
            'guest_category' => 'istri',
            'amount' => 250000,
        ]);

        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
        $this->get(route('login'))
            ->assertDontSee('250.000')
            ->assertDontSee('Tamu Rahasia');

        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Rp 250.000')
            ->assertSee('Tamu Rahasia')
            ->assertSee('Istri');
    }

    public function test_admin_can_log_in_and_log_out(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'a-very-secure-password',
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'a-very-secure-password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }

    public function test_database_seeding_does_not_create_a_default_admin_account(): void
    {
        $this->seed();

        $this->assertDatabaseCount('users', 0);
    }
}
