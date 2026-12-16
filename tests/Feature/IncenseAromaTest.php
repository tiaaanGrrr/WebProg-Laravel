<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Database\Seeders\IncenseProductSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

/** Macam-macam hio beserta deskripsi wanginya. */
class IncenseAromaTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_seeder_adds_incense_variants_once_and_keeps_admin_edits(): void
    {
        $gaharu = Product::factory()->create(['name' => 'Hio Gaharu Wangi Lembut (Isi 300)', 'aroma_family' => null]);
        $this->seed(IncenseProductSeeder::class);
        $count = Product::count();
        $this->assertGreaterThanOrEqual(10, $count);
        $this->assertSame('kayu', $gaharu->refresh()->aroma_family);

        $gaharu->update(['aroma_notes' => 'Catatan dari admin']);
        $this->seed(IncenseProductSeeder::class);
        $this->assertSame($count, Product::count());
        $this->assertSame('Catatan dari admin', $gaharu->refresh()->aroma_notes);

        $melati = Product::firstWhere('name', 'Hio Melati Putih (Isi 200)');
        $this->assertSame('bunga', $melati->aroma_family);
        $this->assertSame('Hio & Incense', $melati->category);
        $this->assertFileExists(public_path($melati->image));
    }

    public function test_catalog_and_detail_show_scent_profile(): void
    {
        $product = Product::factory()->create([
            'name' => 'Hio Lavender Uji', 'category' => 'Hio & Incense', 'stock' => 3,
            'aroma_family' => 'herbal', 'aroma_notes' => 'Lavender segar yang menenangkan', 'aroma_intensity' => 1, 'burn_minutes' => 40,
        ]);

        $this->get(route('products.index'))->assertOk()
            ->assertSee('data-filter-aroma="herbal"', false)->assertSee('data-product-aroma="herbal"', false)->assertSee('Wangi Herbal');
        $this->get(route('products.show', $product))->assertOk()
            ->assertSee('Profil Wangi')->assertSee('Lavender segar yang menenangkan')->assertSee('Lembut')->assertSee('40 menit');
    }

    public function test_admin_saves_scent_profile_and_invalid_values_are_rejected(): void
    {
        $product = Product::factory()->create();
        $data = ['name' => $product->name, 'category' => 'Hio & Incense', 'description' => 'Deskripsi', 'price' => 50000, 'stock' => 5];

        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get(route('admin.products.edit', $product))->assertOk()->assertSee('Profil Wangi');
        $this->put(route('admin.products.update', $product), [...$data, 'aroma_family' => 'bunga', 'aroma_notes' => 'Melati segar', 'aroma_intensity' => 2, 'burn_minutes' => 45])
            ->assertRedirect(route('admin.products.index'));
        $product->refresh();
        $this->assertSame(['bunga', 'Melati segar', 2, 45], [$product->aroma_family, $product->aroma_notes, $product->aroma_intensity, $product->burn_minutes]);

        $this->put(route('admin.products.update', $product), [...$data, 'aroma_family' => 'parfum', 'aroma_intensity' => 7])
            ->assertSessionHasErrors(['aroma_family', 'aroma_intensity']);
    }
}
