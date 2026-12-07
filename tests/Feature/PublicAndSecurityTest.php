<?php

namespace Tests\Feature;

use App\Livewire\Support\HelpCenter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PublicAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_and_seo_health_endpoints_return_success_with_security_headers(): void
    {
        foreach (['/', '/help', '/terms', '/privacy'] as $uri) {
            $response = $this->get($uri);
            $response->assertOk();
            $response->assertHeader('X-Content-Type-Options', 'nosniff');
            $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
            $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
            $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        }

        $this->get('/health')
            ->assertOk()
            ->assertJson([
                'status' => 'ok',
                'database' => 'ok',
                'cache' => 'ok',
            ]);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('/help', false);
    }

    public function test_help_center_search_and_category_filtering_works(): void
    {
        Livewire::test(HelpCenter::class)
            ->set('search', 'NAV')
            ->assertSee('Dari mana pergerakan nilai portofolio virtual dihitung?')
            ->set('search', '')
            ->call('setCategory', 'akun')
            ->assertSee('Bagaimana cara menjaga streak harian tetap bertambah?')
            ->assertDontSee('Bagaimana Robo-Advisor menentukan pembagian aset saya?');
    }

    public function test_unknown_route_renders_branded_404_page(): void
    {
        $this->get('/halaman-yang-tidak-ada-sama-sekali')
            ->assertNotFound()
            ->assertSee('Halaman Tidak Ditemukan');
    }
}
