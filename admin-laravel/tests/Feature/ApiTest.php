<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Usuario;

class ApiTest extends TestCase
{
    public function test_health_check()
    {
        $response = $this->get('/api/health');
        $response->assertStatus(200);
    }

    public function test_login_endpoint()
    {
        $response = $this->postJson('/api/login', [
            'rut' => '11.111.111-1',
            'password' => 'admin123'
        ]);
        
        $response->assertStatus(200)
                 ->assertJsonStructure(['token', 'user']);
    }
}