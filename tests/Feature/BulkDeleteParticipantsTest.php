<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\CreatesParticipants;
use Tests\TestCase;

/** Hapus massal akun uji dari daftar peserta (admin saja, dengan cadangan dan konfirmasi HAPUS). */
class BulkDeleteParticipantsTest extends TestCase
{
    use CreatesParticipants, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        Storage::fake('local');
    }

    public function test_admin_reviews_then_deletes_selected_accounts_with_their_data(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();
        $withData = $this->participant('intervention');
        $withData->sleepDiaries()->create(['diary_date' => now()->subDay()->toDateString(), 'day_type' => 'free_day', 'status' => 'complete']);
        $empty = $this->participant('comparison', onboarded: false);
        $kept = $this->participant('comparison');

        $this->actingAs($admin)->get('/admin/peserta')->assertOk()->assertSee('Hapus terpilih');

        $this->actingAs($admin)->post('/admin/peserta/hapus', ['ids' => [$withData->id, $empty->id, $admin->id]])->assertOk()
            ->assertSee('Hapus 2 peserta?')->assertSee($withData->username)->assertSee('catatan tidur')->assertDontSee('Administrator');

        // Tanpa kata konfirmasi: tidak ada yang terhapus.
        $this->actingAs($admin)->delete('/admin/peserta/hapus', ['ids' => [$withData->id], 'confirm' => 'hapus'])
            ->assertRedirect(route('admin.participants.index'))->assertSessionHasErrors('delete');
        $this->assertNotNull($withData->fresh());

        $this->actingAs($admin)->delete('/admin/peserta/hapus', ['ids' => [$withData->id, $empty->id, $admin->id], 'confirm' => 'HAPUS'])
            ->assertRedirect(route('admin.participants.index'))->assertSessionHas('status');

        $this->assertNull($withData->fresh());
        $this->assertNull($empty->fresh());
        $this->assertNotNull($kept->fresh());
        $this->assertNotNull($admin->fresh());
        $this->assertDatabaseMissing('sleep_diaries', ['user_id' => $withData->id]);
        $this->assertNotEmpty(Storage::disk('local')->files('backups'));
        $log = AuditLog::where('action', 'participants_bulk_deleted')->firstOrFail();
        $this->assertSame([$withData->username], $log->new_values['with_research_data']);
    }

    public function test_researcher_cannot_bulk_delete(): void
    {
        $researcher = User::create(['username' => 'peneliti', 'name' => 'Peneliti', 'role' => User::ROLE_RESEARCHER, 'password' => 'password', 'status' => 'active']);
        $p = $this->participant('comparison');

        $this->actingAs($researcher)->get('/admin/peserta')->assertOk()->assertDontSee('Hapus terpilih');
        $this->actingAs($researcher)->delete('/admin/peserta/hapus', ['ids' => [$p->id], 'confirm' => 'HAPUS'])->assertForbidden();
        $this->assertNotNull($p->fresh());
    }
}
