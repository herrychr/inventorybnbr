<?php

namespace Tests\Feature;

use Tests\TestCase;

class PrototypePagesTest extends TestCase
{
    public function test_all_fase_1_pages_render_without_a_database(): void
    {
        $paths = [
            '/login',
            '/dashboard',
            '/items',
            '/items?type=asset&condition=baik',
            '/items/create',
            '/items/LPT-2024-0001',
            '/items/LPT-2024-0001/edit',
            '/labels',
            '/labels?items=LPT-2024-0001,ATK-2025-0001',
            '/scan',
            '/master/locations',
            '/master/rooms',
            '/master/rooms?location=1',
            '/master/categories',
            '/master/users',
            '/master/users?role=admin',
            '/maintenances',
            '/maintenances?status=pending',
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_a_scanned_code_redirects_to_the_item_detail(): void
    {
        $this->get('/items/scan/LPT-2024-0001')
            ->assertRedirect(route('items.show', ['item_code' => 'LPT-2024-0001']));
    }

    public function test_an_unknown_item_returns_not_found(): void
    {
        $this->get('/items/TIDAK-ADA-0000')->assertNotFound();
    }
}
