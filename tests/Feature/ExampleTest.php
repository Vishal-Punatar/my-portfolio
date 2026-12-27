<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee(config('portfolio.name'))
            ->assertSee(config('portfolio.role'))
            ->assertSee(config('portfolio.summary'))
            ->assertDontSee('Senior Backend Developer · 3 years of experience')
            ->assertDontSee('Built with Laravel and care.')
            ->assertDontSee('Surat - 394405, Gujarat')
            ->assertSee('ThinkChat')
            ->assertSee('Built with AI assistance, this Laravel and React AI chat application')
            ->assertSee('Built with AI assistance, this project and team management platform')
            ->assertSee('Serveravatar Cloud Technologies')
            ->assertSee('images/vishal-profile.jpg')
            ->assertSee('Get in touch')
            ->assertSee('linkedin-icon')
            ->assertSee('Selected')
            ->assertSee('backend projects')
            ->assertSee(config('portfolio.email'));
    }
}
