<?php

namespace Tests\Feature;

use App\Models\ExportBatch;
use App\Models\User;
use App\Services\Ionos\IonosSync;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class IonosSyncTest extends TestCase
{
    use RefreshDatabase;

    private const SECRET = 'test-secret-test-secret-test-secret-1234';

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.ionos.url' => 'https://ionos.test', 'services.ionos.secret' => self::SECRET]);
        Http::fake(['ionos.test/*' => Http::response(['ok' => true, 'export_batches' => 1, 'users' => 1])]);
    }

    private function admin(): User
    {
        return User::create([
            'name' => 'Admin', 'email' => 'admin@example.com', 'password' => Hash::make('secret123'),
            'role' => 'admin', 'is_active' => true, 'can_kyntus' => true, 'can_tesseo' => true,
        ]);
    }

    private function batch(): ExportBatch
    {
        return ExportBatch::create([
            'societe' => 'kyntus', 'type' => 'RACC', 'original_filename' => 'RACC_M11.csv',
            'stored_path' => 'exports/secret.csv', 'row_count' => 3, 'total' => 100, 'total_brut' => 120, 'cq' => 100,
        ]);
    }

    public function test_push_sends_signed_payload_without_files_or_rows(): void
    {
        $this->admin();
        $this->batch();

        $this->artisan('ionos:sync')->assertSuccessful();

        Http::assertSent(function (Request $request) {
            $body = $request->body();
            $data = json_decode($body, true);
            $expected = hash_hmac('sha256', $request->header('X-Sync-Timestamp')[0].'.'.$body, self::SECRET);

            return $request->url() === 'https://ionos.test/api/sync'
                && hash_equals($expected, $request->header('X-Sync-Signature')[0])
                && count($data['export_batches']) === 1
                && ! array_key_exists('stored_path', $data['export_batches'][0])
                && ! array_key_exists('export_rows', $data)
                && str_starts_with($data['users'][0]['password'], '$2y$');
        });
    }

    public function test_admin_change_triggers_sync_but_reading_does_not(): void
    {
        $admin = $this->admin();
        $batch = $this->batch();

        $this->actingAs($admin)->get('/exports?societe=kyntus');
        Http::assertNothingSent();

        $this->actingAs($admin)->post("/exports/{$batch->id}/calcul", ['cq' => '97,5', 'mt_facture' => '1000'])
            ->assertRedirect();
        Http::assertSentCount(1);
    }

    public function test_disabled_when_not_configured(): void
    {
        config(['services.ionos.url' => null]);
        $this->assertFalse(IonosSync::enabled());
        $this->artisan('ionos:sync')->assertSuccessful();
        Http::assertNothingSent();
    }
}
