<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $this->seed();

        $this->get('/login')->assertStatus(200);
        $this->get('/')->assertRedirect('/login');

        $owner = User::where('role', 'owner')->firstOrFail();
        $this->actingAs($owner);

        $this->get('/')->assertStatus(200);
        $this->get('/kasir')->assertStatus(200);
        $this->get('/piutang')->assertStatus(200);
        $this->get('/laporan')->assertStatus(200);
        $this->get('/modal')->assertStatus(200);
        $this->get('/produk')->assertStatus(200);
        $this->get('/pelanggan')->assertStatus(200);
        $this->get('/pengeluaran')->assertStatus(200);
        $this->get('/bahan-baku')->assertStatus(200);
        $this->get('/stok')->assertRedirect('/bahan-baku');
    }
}
