<?php

namespace Tests\Feature;

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Products\Index;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class MarketplaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_pages_are_public_and_dashboard_requires_a_signed_in_user(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Selamat datang');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Bikin akun,');

        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_users_can_register_login_and_logout_without_a_starter_kit(): void
    {
        Livewire::test(Register::class)
            ->set('name', 'Nadia Putri')
            ->set('email', 'nadia@example.test')
            ->set('password', 'password-123')
            ->set('password_confirmation', 'password-123')
            ->call('register')
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'nadia@example.test']);
        $this->assertNotSame('password-123', User::where('email', 'nadia@example.test')->value('password'));

        Livewire::test(Index::class)
            ->call('logout')
            ->assertRedirect(route('login'));
        $this->assertGuest();

        Livewire::test(Login::class)
            ->set('email', 'nadia@example.test')
            ->set('password', 'password-123')
            ->call('login')
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
    }

    public function test_invalid_login_is_rejected(): void
    {
        User::factory()->create([
            'email' => 'owner@example.test',
            'password' => Hash::make('correct-password'),
        ]);

        Livewire::test(Login::class)
            ->set('email', 'owner@example.test')
            ->set('password', 'incorrect-password')
            ->call('login')
            ->assertHasErrors('email');

        $this->assertGuest();
    }

    public function test_product_seeder_adds_five_starter_products(): void
    {
        $this->seed(ProductSeeder::class);

        $this->assertDatabaseCount('products', 5);
    }

    public function test_dashboard_renders_cached_products_across_database_cache_requests(): void
    {
        config(['cache.default' => 'database']);
        $this->seed(ProductSeeder::class);
        $this->actingAs(User::factory()->create());

        Livewire::test(Index::class)
            ->assertSee('Kemeja Linen')
            ->set('search', 'Kemeja')
            ->assertSee('Kemeja Linen')
            ->assertDontSee('Tas Kanvas Urban');

        $this->assertIsArray(Cache::store('database')->get('products.list.v2.active'));
        $this->assertIsArray(Cache::store('database')->get('products.categories.v2'));
    }

    public function test_products_can_be_searched_updated_trashed_restored_and_deleted_permanently(): void
    {
        $this->actingAs(User::factory()->create());

        $component = Livewire::test(Index::class)
            ->call('startCreate')
            ->set('name', 'Kamera Saku')
            ->set('sku', 'CAM-001')
            ->set('productCategory', 'Elektronik')
            ->set('price', '450000')
            ->set('stock', '8')
            ->call('saveProduct')
            ->assertHasNoErrors();

        $product = Product::where('sku', 'CAM-001')->firstOrFail();
        $this->assertSame(1, Cache::get('products.statistics')['total_products']);

        $component->set('search', 'kamera')->assertSee('Kamera Saku');
        $component->call('editProduct', $product->id)
            ->set('name', 'Kamera Saku Plus')
            ->call('saveProduct');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Kamera Saku Plus',
        ]);

        $component->call('moveToTrash', $product->id);
        $this->assertSoftDeleted('products', ['id' => $product->id]);

        $component->set('showTrash', true)
            ->assertSee('Kamera Saku Plus')
            ->call('restoreProduct', $product->id);
        $this->assertNotSoftDeleted('products', ['id' => $product->id]);

        $component->call('moveToTrash', $product->id)
            ->call('forceDeleteProduct', $product->id);
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
