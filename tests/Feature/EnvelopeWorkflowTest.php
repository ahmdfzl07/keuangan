<?php

namespace Tests\Feature;

use App\Models\Envelope;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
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
            ->assertSee('Orang Tua carol')
            ->assertSee('Jumlah uang')
            ->assertSee('placeholder="Contoh: 500.000"', false)
            ->assertSee(route('login'));

        $response = $this->post(route('envelopes.store'), [
            'guest_name' => 'Tamu Undangan',
            'guest_category' => 'orang_tua_carol',
            'amount' => '1.250.000',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('success');
        $response->assertDontSee('Tamu Undangan');
        $this->assertDatabaseHas('envelopes', [
            'guest_name' => 'Tamu Undangan',
            'guest_category' => 'orang_tua_carol',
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

    public function test_a_guest_can_save_a_gift_without_entering_an_amount(): void
    {
        $this->post(route('envelopes.store'), [
            'guest_name' => 'Tamu Memberi Kado',
            'guest_category' => 'aji',
            'is_gift' => '1',
        ])
            ->assertRedirect(route('home'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('envelopes', [
            'guest_name' => 'Tamu Memberi Kado',
            'guest_category' => 'aji',
            'is_gift' => true,
            'amount' => null,
        ]);
    }

    public function test_only_an_authenticated_admin_can_view_the_total_and_guest_records(): void
    {
        Envelope::create([
            'guest_name' => 'Tamu Rahasia',
            'guest_category' => 'carol',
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
            ->assertSee('carol');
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

    public function test_only_an_admin_can_download_an_excel_workbook_with_all_envelopes(): void
    {
        $this->get(route('envelopes.export'))
            ->assertRedirect(route('login'));

        for ($number = 1; $number <= 16; $number++) {
            Envelope::create([
                'guest_name' => 'Tamu '.$number,
                'guest_category' => 'aji',
                'amount' => 1000,
            ]);
        }

        Envelope::create([
            'guest_name' => '=HYPERLINK("https://example.com")',
            'guest_category' => 'carol',
            'amount' => 5000,
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->get(route('envelopes.export'));

        $response->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $content = $response->streamedContent();
        $this->assertStringStartsWith('PK', $content);

        $temporaryFile = tempnam(sys_get_temp_dir(), 'envelope-export-');

        try {
            file_put_contents($temporaryFile, $content);
            $sheet = IOFactory::load($temporaryFile)->getActiveSheet();

            $this->assertSame('Nama Tamu', $sheet->getCell('B1')->getValue());
            $this->assertSame('Tamu 16', $sheet->getCell('B17')->getValue());
            $this->assertSame('=HYPERLINK("https://example.com")', $sheet->getCell('B18')->getValue());
            $this->assertSame(DataType::TYPE_STRING, $sheet->getCell('B18')->getDataType());
            $this->assertSame(21000, $sheet->getCell('D19')->getValue());
        } finally {
            unlink($temporaryFile);
        }
    }

    public function test_dashboard_filters_also_limit_the_export_and_summary(): void
    {
        Envelope::create([
            'guest_name' => 'Sari Hari Ini',
            'guest_category' => 'istri',
            'amount' => 25000,
        ]);
        $older = Envelope::create([
            'guest_name' => 'Sari Kemarin',
            'guest_category' => 'istri',
            'amount' => 50000,
        ]);
        $older->forceFill(['created_at' => Carbon::today()->subDay()])->saveQuietly();
        Envelope::create([
            'guest_name' => 'Tamu Lain',
            'guest_category' => 'aji',
            'amount' => 75000,
        ]);

        $filters = [
            'search' => 'Sari',
            'category' => 'carol',
            'from' => Carbon::today()->toDateString(),
            'to' => Carbon::today()->toDateString(),
        ];
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('dashboard', $filters))
            ->assertOk()
            ->assertSee('Sari Hari Ini')
            ->assertDontSee('Sari Kemarin')
            ->assertDontSee('Tamu Lain')
            ->assertSee('Rp 25.000')
            ->assertSee(route('envelopes.export', $filters));

        $response = $this->get(route('envelopes.export', $filters));
        $response->assertOk();

        $temporaryFile = tempnam(sys_get_temp_dir(), 'envelope-filtered-export-');

        try {
            file_put_contents($temporaryFile, $response->streamedContent());
            $sheet = IOFactory::load($temporaryFile)->getActiveSheet();

            $this->assertSame('Sari Hari Ini', $sheet->getCell('B2')->getValue());
            $this->assertSame('TOTAL', $sheet->getCell('A3')->getValue());
            $this->assertSame(25000, $sheet->getCell('D3')->getValue());
        } finally {
            unlink($temporaryFile);
        }
    }

    public function test_database_seeding_does_not_create_a_default_admin_account(): void
    {
        $this->seed();

        $this->assertDatabaseCount('users', 0);
    }
}
