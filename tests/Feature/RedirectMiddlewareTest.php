<?php

namespace Tests\Feature;

use App\Models\Redirect;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RedirectMiddlewareTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('redirects', function (Blueprint $table) {
            $table->id();
            $table->string('old_url');
            $table->string('new_url');
            $table->unsignedSmallInteger('redirect_type')->default(301);
            $table->timestamps();
            $table->index('old_url');
        });
    }

    public function test_old_url_redirects_to_new_url_with_configured_status(): void
    {
        Redirect::create([
            'old_url' => 'http://127.0.0.1:8000/legacy-page',
            'new_url' => 'http://127.0.0.1:8000/shop',
            'redirect_type' => 301,
        ]);

        $response = $this->get('/legacy-page');

        $response->assertRedirect('http://127.0.0.1:8000/shop');
        $response->assertStatus(301);
    }

    public function test_old_url_redirects_even_when_the_route_still_exists(): void
    {
        Route::get('/legacy-page', fn () => 'old page');

        Redirect::create([
            'old_url' => 'http://127.0.0.1:8000/legacy-page',
            'new_url' => 'http://127.0.0.1:8000/contact',
            'redirect_type' => 302,
        ]);

        $response = $this->get('/legacy-page');

        $response->assertRedirect('http://127.0.0.1:8000/contact');
        $response->assertStatus(302);
    }
}
