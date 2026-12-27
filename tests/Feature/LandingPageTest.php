<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageTest extends TestCase
{
    public function test_landing_page_renders_successfully_with_six_feature_areas(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('SkillBridge');
        $response->assertSee('Asesmen Kompetensi');
        $response->assertSee('Rekomendasi Belajar');
        $response->assertSee('Simulasi Wawancara');
        $response->assertSee('Galeri Portofolio');
        $response->assertSee('Resume ATS Friendly');
        $response->assertSee('Portal Kerja');
        $response->assertSee('Mulai Evaluasi Karir');
    }
}
