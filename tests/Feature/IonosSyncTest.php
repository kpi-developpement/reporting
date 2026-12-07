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

    public function test_suivi_validations_are_parsed_and_computed(): void
    {
        $this->admin();
        $rows = [
            ['kyntus', 'RACC', 11, '1 003 545,80', '802 836,64', '104 522,11', null, null],
            ['tisseo', 'B2B RACC', 3, '500,00', null, null, '300', 'Attente'],
            ['kyntus', 'PRESTA', 3, '10', '10', '10', null, null],
        ];
        foreach ($rows as [$soc, $type, $m, $att, $mf, $dv, $lie, $wsf]) {
            \DB::table('suivi_mensuels')->insert([
                'societe' => $soc, 'type' => $type, 'annee' => 2026, 'mois' => $m, 'mt_attachement' => $att,
                'montant_facture' => $mf, 'delta_vf' => $dv, 'delta_lie' => $lie, 'delta_wsf' => $wsf,
            ]);
        }

        $out = collect(app(IonosSync::class)->suiviValidations())->keyBy('type');

        $this->assertCount(2, $out); // PRESTA n'a pas de MT validé VF
        $this->assertSame(907358.75, $out['RACC']['mt_valide_vf']);
        $this->assertSame(1003545.8, $out['RACC']['mt_attachement']);
        $this->assertSame('Clos', $out['RACC']['etat']);
        $this->assertSame('tesseo', $out['B2B RACC']['societe']);
        $this->assertSame(300.0, $out['B2B RACC']['mt_valide_vf']); // « Attente » = texte → compte pour vide
        $this->assertSame('Clos', $out['B2B RACC']['etat']);
    }

    public function test_disabled_when_not_configured(): void
    {
        config(['services.ionos.url' => null]);
        $this->assertFalse(IonosSync::enabled());
        $this->artisan('ionos:sync')->assertSuccessful();
        Http::assertNothingSent();
    }
}
