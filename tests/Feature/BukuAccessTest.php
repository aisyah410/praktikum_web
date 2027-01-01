<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BukuAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_pembaca_tidak_bisa_menambah_buku(): void
    {
        $pembaca = User::factory()->create([
            'role' => 'pembaca',
        ]);

        $kategori = Kategori::create([
            'nama' => 'Kategori Uji',
        ]);

        $response = $this->actingAs($pembaca)->post('/buku', [
            'kode' => 'BKTEST01',
            'judul' => 'Buku Uji Pembaca',
            'kategori_id' => $kategori->id,
        ]);

        $response->assertForbidden();

        $this->assertDatabaseMissing('bukus', [
            'kode' => 'BKTEST01',
        ]);
    }

    public function test_pembaca_tidak_bisa_mengubah_buku(): void
    {
        $pembaca = User::factory()->create([
            'role' => 'pembaca',
        ]);

        $kategori = Kategori::create([
            'nama' => 'Kategori Uji',
        ]);

        $buku = Buku::create([
            'kode' => 'BKTEST02',
            'judul' => 'Buku Sebelum Diubah',
            'kategori_id' => $kategori->id,
        ]);

        $response = $this->actingAs($pembaca)->put('/buku/'.$buku->id, [
            'kode' => 'BKTEST02',
            'judul' => 'Buku Setelah Diubah',
            'kategori_id' => $kategori->id,
        ]);

        $response->assertForbidden();

        $this->assertDatabaseHas('bukus', [
            'id' => $buku->id,
            'judul' => 'Buku Sebelum Diubah',
        ]);
    }

    public function test_pembaca_tidak_bisa_menghapus_buku(): void
    {
        $pembaca = User::factory()->create([
            'role' => 'pembaca',
        ]);

        $kategori = Kategori::create([
            'nama' => 'Kategori Uji',
        ]);

        $buku = Buku::create([
            'kode' => 'BKTEST03',
            'judul' => 'Buku Tidak Boleh Dihapus',
            'kategori_id' => $kategori->id,
        ]);

        $response = $this->actingAs($pembaca)
            ->delete('/buku/'.$buku->id);

        $response->assertForbidden();

        $this->assertDatabaseHas('bukus', [
            'id' => $buku->id,
            'judul' => 'Buku Tidak Boleh Dihapus',
        ]);
    }
}