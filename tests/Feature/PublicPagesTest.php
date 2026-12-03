<?php

namespace Tests\Feature;

use App\Livewire\SendEmailForm;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    #[DataProvider('publicPages')]
    public function test_public_pages_can_be_rendered(string $path, string $view): void
    {
        $this->get($path)
            ->assertOk()
            ->assertViewIs($view);
    }

    public static function publicPages(): array
    {
        return [
            'home' => ['/', 'welcome'],
            'services' => ['/szolgaltatasok', 'szolgaltatasok'],
            'privacy' => ['/adatkezelesi-nyilatkozat', 'adatkezelesi-nyilatkozat'],
            'contact confirmation' => ['/sikeres-uzenetkuldes', 'sikeres-uzenetkuldes'],
        ];
    }

    public function test_home_page_contains_the_contact_form(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeLivewire(SendEmailForm::class);
    }
}
