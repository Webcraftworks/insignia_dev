<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomepageReviewsSafetyTest extends TestCase
{
    public function test_homepage_loads_without_reviews_table(): void
    {
        $response = $this->get('/');

        $response->assertOk();
    }
}
