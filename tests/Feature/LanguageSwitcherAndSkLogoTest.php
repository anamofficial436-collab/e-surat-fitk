<?php

namespace Tests\Feature;

use App\Models\JenisSurat;
use Tests\TestCase;

class LanguageSwitcherAndSkLogoTest extends TestCase
{
    /**
     * Test switching languages to English and Arabic on Landing Page.
     */
    public function test_language_switcher_and_landing_translations(): void
    {
        // 1. Default / ID
        $responseId = $this->withSession(['locale' => 'id'])->get('/');
        $responseId->assertStatus(200);
        $responseId->assertSee('Ajukan Surat Sekarang');
        $responseId->assertSee('4 Layanan Surat Akademik Utama');
        $responseId->assertSee('dir="ltr"', false);

        // 2. Switch to English
        $switchEn = $this->get('/lang/en');
        $switchEn->assertRedirect();
        $switchEn->assertSessionHas('locale', 'en');

        $responseEn = $this->withSession(['locale' => 'en'])->get('/');
        $responseEn->assertStatus(200);
        $responseEn->assertSee('Apply for Letter Now');
        $responseEn->assertSee('4 Main Academic Letter Services');
        $responseEn->assertSee('dir="ltr"', false);

        // 3. Switch to Arabic
        $switchAr = $this->get('/lang/ar');
        $switchAr->assertRedirect();
        $switchAr->assertSessionHas('locale', 'ar');

        $responseAr = $this->withSession(['locale' => 'ar'])->get('/');
        $responseAr->assertStatus(200);
        $responseAr->assertSee('قدم طلبك الآن');
        $responseAr->assertSee('أبرز ٤ خدمات خطابات أكاديمية');
        $responseAr->assertSee('dir="rtl"', false);
    }

    /**
     * Test SK Cuti and SK Aktif Kuliah have centered logo and Mengingat numbering.
     */
    public function test_sk_cuti_and_sk_aktif_have_centered_logo_and_numbering(): void
    {
        // SK Cuti
        $skCuti = JenisSurat::where('kode_jenis', 'SKCUTIKULI')->first();
        $this->assertNotNull($skCuti);
        $this->assertStringContainsString('text-align:center;', $skCuti->content_template);
        $this->assertStringContainsString('{logo_url}', $skCuti->content_template);

        // SK Aktif Kuliah
        $skAktif = JenisSurat::where('kode_jenis', 'SKAKTIFSET')->first();
        $this->assertNotNull($skAktif);
        $this->assertStringContainsString('text-align:center;', $skAktif->content_template);
        $this->assertStringContainsString('{logo_url}', $skAktif->content_template);
        
        // Memastikan klausul Mengingat memiliki nomor 1 s.d. 7
        $this->assertStringContainsString('1. ', $skAktif->content_template);
        $this->assertStringContainsString('2. ', $skAktif->content_template);
        $this->assertStringContainsString('3. ', $skAktif->content_template);
        $this->assertStringContainsString('4. ', $skAktif->content_template);
        $this->assertStringContainsString('5. ', $skAktif->content_template);
        $this->assertStringContainsString('6. ', $skAktif->content_template);
        $this->assertStringContainsString('7. ', $skAktif->content_template);
    }
}
