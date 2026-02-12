<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/admin/tickets');

        $response->assertRedirect('/login');
    }

    public function test_manager_can_access_admin_area(): void
    {
        Role::firstOrCreate(['name' => 'manager']);

        $user = User::factory()->create();
        $user->assignRole('manager');

        $response = $this->actingAs($user)->get('/admin/tickets');

        $response->assertOk();
    }
}
