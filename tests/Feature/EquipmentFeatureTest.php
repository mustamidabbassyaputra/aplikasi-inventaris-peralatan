<?php
namespace Tests\Feature;

use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EquipmentFeatureTest extends TestCase
{
    use RefreshDatabase;

    // Membuat kategori untuk kebutuhan pengujian
    private function buatKategori(): Category
    {
        return Category::create([
            'name' => 'Elektronik',
            'description' => 'Peralatan elektronik',
        ]);
    }

    // Membuat data peralatan untuk kebutuhan pengujian
    private function buatPeralatan(Category $category, string $code = 'LAB-001'): Equipment
    {
        return Equipment::create([
            'category_id' => $category->id,
            'code' => $code,
            'name' => 'Laptop Testing',
            'brand' => 'Lenovo',
            'condition' => 'baik',
        ]);
    }

    // 1. Menguji validasi ketika form kosong
    public function test_form_kosong_menampilkan_validasi(): void
    {
        $response = $this->post(route('equipments.store'), []);

        $response->assertSessionHasErrors([
            'category_id',
            'code',
            'name',
            'condition',
        ]);
    }

    // 2. Menguji kode peralatan yang duplikat
    public function test_kode_peralatan_duplikat_ditolak(): void
    {
        $category = $this->buatKategori();
        $this->buatPeralatan($category, 'LAB-001');

        $response = $this->post(route('equipments.store'), [
            'category_id' => $category->id,
            'code' => 'LAB-001',
            'name' => 'Laptop Baru',
            'brand' => 'Asus',
            'condition' => 'baik',
        ]);

        $response->assertSessionHasErrors(['code']);
    }

    // 3. Menguji edit dengan kode yang tetap sama
    public function test_edit_peralatan_dengan_kode_yang_sama(): void
    {
        $category = $this->buatKategori();
        $equipment = $this->buatPeralatan($category, 'LAB-002');

        $response = $this->put(
            route('equipments.update', $equipment->id),
            [
                'category_id' => $category->id,
                'code' => 'LAB-002',
                'name' => 'Laptop Lenovo Gen 2',
                'brand' => 'Lenovo',
                'condition' => 'baik',
            ]
        );

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('equipments.index'));

        $this->assertDatabaseHas('equipments', [
            'id' => $equipment->id,
            'code' => 'LAB-002',
            'name' => 'Laptop Lenovo Gen 2',
        ]);
    }

    // 4. Menguji penyimpanan peralatan baru dengan kode LAB-016
    public function test_menyimpan_peralatan_baru_lab_016(): void
    {
        $category = $this->buatKategori();

        $response = $this->post(route('equipments.store'), [
            'category_id' => $category->id,
            'code' => 'LAB-016',
            'name' => 'Laptop Lenovo',
            'brand' => 'Lenovo',
            'condition' => 'baik',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('equipments.index'));

        $this->assertDatabaseHas('equipments', [
            'code' => 'LAB-016',
            'name' => 'Laptop Lenovo',
        ]);
    }

    // 5. Menguji pencarian dan filter kategori
    public function test_pencarian_dan_filter_kategori(): void
    {
        $elektronik = $this->buatKategori();

        $furniture = Category::create([
            'name' => 'Furniture',
            'description' => 'Peralatan furniture',
        ]);

        $this->buatPeralatan($elektronik, 'LAB-003');

        Equipment::create([
            'category_id' => $furniture->id,
            'code' => 'LAB-004',
            'name' => 'Meja Kerja',
            'brand' => 'Olympic',
            'condition' => 'baik',
        ]);

        $response = $this->get(route('equipments.index', [
            'search' => 'Laptop',
            'category_id' => $elektronik->id,
        ]));

        $response->assertStatus(200);
        $response->assertSee('LAB-003');
        $response->assertDontSee('LAB-004');
    }

    // 6. Menguji pagination dengan query string
    public function test_pagination_mempertahankan_query_string(): void
    {
        $category = $this->buatKategori();

        for ($i = 1; $i <= 12; $i++) {
            $this->buatPeralatan(
                $category,
                'LAB-' . str_pad($i, 3, '0', STR_PAD_LEFT)
            );
        }

        $response = $this->get(route('equipments.index', [
            'search' => 'LAB',
        ]));

        $response->assertStatus(200);
        $response->assertSee('search=LAB');
    }

    // 7. Menguji halaman detail dengan ID yang tidak tersedia
    public function test_id_peralatan_tidak_valid_menampilkan_404(): void
    {
        $response = $this->get(route('equipments.show', 99999));

        $response->assertStatus(404);
    }

    // 8. Menguji penghapusan kategori yang masih digunakan
    public function test_kategori_yang_masih_digunakan_tidak_dapat_dihapus(): void
    {
        $category = $this->buatKategori();
        $this->buatPeralatan($category, 'LAB-005');

        $response = $this->delete(
            route('categories.destroy', $category->id)
        );

        $response->assertRedirect(route('categories.index'));
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
        ]);
    }
}
