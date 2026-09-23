<?php

namespace Database\Seeders;

use App\Models\Redirect;
use Illuminate\Database\Seeder;

class RedirectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $redirects = [
            [
                'old_url' => 'http://127.0.0.1:8000/journal',
                'new_url' => 'http://127.0.0.1:8000/blog',
                'redirect_type' => 308,
            ],
            [
                'old_url' => 'http://127.0.0.1:8000/legacy-page',
                'new_url' => 'http://127.0.0.1:8000/shop',
                'redirect_type' => 301,
            ],
        ];

        foreach ($redirects as $redirect) {
            Redirect::updateOrCreate(
                ['old_url' => $redirect['old_url']],
                $redirect
            );
        }
    }
}
