<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPpdbTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function admin_dapat_login_dan_mengakses_dashboard()
    {
        User::create([
            'name' => 'Admin PPDB',
            'email' => 'admin@smasantopaulus.sch.id',
            'password' => bcrypt('ppdb123'),
        ]);

        $response = $this->post(route('admin.login.post'), [
            'email' => 'admin@smasantopaulus.sch.id',
            'password' => 'ppdb123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Dashboard Admin PPDB');
    }

    /** @test */
    public function non_admin_tidak_dapat_mengakses_admin()
    {
        User::create([
            'name' => 'User Biasa',
            'email' => 'user@example.com',
            'password' => bcrypt('password'),
        ]);

        $this->post(route('ppdb.login.post'), [
            'email' => 'user@example.com',
            'password' => 'password',
        ]);

        $this->get(route('admin.dashboard'))->assertStatus(403);
    }
}
