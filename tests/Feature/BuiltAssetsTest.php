<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\URL;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class BuiltAssetsTest extends TestCase
{
    private string $temporaryPublicPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->temporaryPublicPath = sys_get_temp_dir().'/kriszvill-assets-'.bin2hex(random_bytes(8));
        mkdir($this->temporaryPublicPath);
        file_put_contents($this->temporaryPublicPath.'/hot', 'http://localhost:5173');
        $this->app->usePublicPath($this->temporaryPublicPath);
    }

    protected function tearDown(): void
    {
        try {
            unlink($this->temporaryPublicPath.'/hot');
            rmdir($this->temporaryPublicPath);
        } finally {
            parent::tearDown();
        }
    }

    #[DataProvider('assetPages')]
    public function test_pages_use_built_assets_without_a_manifest_even_with_a_stale_hot_file(string $path): void
    {
        $response = $this->get($path)
            ->assertOk()
            ->assertDontSee('localhost:5173', false)
            ->assertDontSee('/@vite/client', false)
            ->assertDontSee('/resources/css/app.css', false)
            ->assertDontSee('/resources/js/app.js', false);

        $this->assertMatchesRegularExpression(
            '~<link\b(?=[^>]*\brel="stylesheet")[^>]*\bhref="https?://[^"<>]+/build/assets/[^"<>]+\.css"~',
            $response->getContent(),
        );
        $this->assertMatchesRegularExpression(
            '~<script\b(?=[^>]*\btype="module")[^>]*\bsrc="https?://[^"<>]+/build/assets/[^"<>]+\.js"~',
            $response->getContent(),
        );
    }

    public static function assetPages(): array
    {
        return [
            'public page' => ['/'],
            'login page' => ['/login'],
        ];
    }

    public function test_built_asset_urls_follow_the_https_root_and_installation_subdirectory(): void
    {
        URL::forceRootUrl('https://example.test/subdir');
        URL::forceScheme('https');

        $response = $this->get('https://example.test/')->assertOk();

        $this->assertMatchesRegularExpression(
            '~href="https://example\.test/subdir/build/assets/[^"<>]+\.css"~',
            $response->getContent(),
        );
        $this->assertMatchesRegularExpression(
            '~src="https://example\.test/subdir/build/assets/[^"<>]+\.js"~',
            $response->getContent(),
        );
    }
}
