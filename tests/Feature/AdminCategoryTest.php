<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCategoryTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role): User
    {
        static $counter = 1;
        $num = $counter++;

        return User::create([
            'name' => ucfirst($role) . ' ' . $num,
            'email' => "{$role}{$num}@example.com",
            'phone' => '0812345678' . $num,
            'password' => 'password123',
            'role' => $role,
        ]);
    }

    public function test_guest_is_redirected_from_admin_categories(): void
    {
        $response = $this->get(route('admin.categories.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_customer_cannot_access_admin_categories(): void
    {
        $customer = $this->makeUser('customer');

        $response = $this->actingAs($customer)->get(route('admin.categories.index'));

        $response->assertStatus(403);
    }

    public function test_admin_can_view_and_create_category(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)
            ->get(route('admin.categories.index'))
            ->assertStatus(200)
            ->assertSee('Kelola Kategori');

        $response = $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Artisan Pastry',
            'description' => 'Aneka pastry renyah berlapis mentega.',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', [
            'name' => 'Artisan Pastry',
            'is_active' => 1,
        ]);
    }

    public function test_admin_can_update_category(): void
    {
        $admin = $this->makeUser('admin');
        $category = Category::create([
            'name' => 'Viennoiserie',
            'description' => 'Roti lapis.',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.categories.update', $category), [
            'name' => 'Viennoiserie Klasik',
            'description' => 'Roti lapis mentega Prancis.',
            'is_active' => '0',
        ]);

        $response->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Viennoiserie Klasik',
            'is_active' => 0,
        ]);
    }

    public function test_admin_cannot_delete_category_with_products_but_can_delete_empty_category(): void
    {
        $admin = $this->makeUser('admin');
        $usedCategory = Category::create(['name' => 'Sourdough', 'is_active' => true]);
        $emptyCategory = Category::create(['name' => 'Seasonal', 'is_active' => true]);

        Product::create([
            'category_id' => $usedCategory->id,
            'name' => 'Campagne Loaf',
            'price' => 55000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $usedCategory))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $usedCategory->id]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $emptyCategory))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', ['id' => $emptyCategory->id]);
    }
}
