<?php

namespace Tests\Feature;

use App\Filament\Widgets\FinancialStatsWidget;
use App\Filament\Widgets\LatestProductsWidget;
use App\Filament\Widgets\RevenueBarChartWidget;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_modern_light_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('--default-theme-mode: light', false);
        $response->assertSee('Velora Admin Portal');
        $response->assertSeeLivewire(FinancialStatsWidget::class);
        $response->assertSeeLivewire(RevenueBarChartWidget::class);
        $response->assertSeeLivewire(LatestProductsWidget::class);
        $response->assertDontSee('FilamentInfoWidget');
    }

    public function test_financial_stats_widget_calculates_profit_loss_and_net_income(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Order::create([
            'order_number' => 'ORD-PROFIT-001',
            'user_id' => $admin->id,
            'customer_name' => 'Budi',
            'customer_email' => 'budi@example.com',
            'customer_phone' => '08123456789',
            'shipping_address' => 'Jl. Merdeka 1',
            'shipping_city' => 'Jakarta',
            'payment_status' => 'paid',
            'status' => 'completed',
            'subtotal' => 500000,
            'total_amount' => 500000,
        ]);

        Order::create([
            'order_number' => 'ORD-LOSS-001',
            'user_id' => $admin->id,
            'customer_name' => 'Siti',
            'customer_email' => 'siti@example.com',
            'customer_phone' => '08123456780',
            'shipping_address' => 'Jl. Sudirman 2',
            'shipping_city' => 'Bandung',
            'payment_status' => 'refunded',
            'status' => 'cancelled',
            'subtotal' => 150000,
            'total_amount' => 150000,
        ]);

        $this->actingAs($admin);

        Livewire::test(FinancialStatsWidget::class)
            ->assertSee('Rp 500.000')
            ->assertSee('Rp 150.000')
            ->assertSee('Rp 350.000');
    }

    public function test_revenue_bar_chart_widget_renders_datasets(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        Livewire::test(RevenueBarChartWidget::class)
            ->assertSee('Statistik Keuangan & Pendapatan Bersih')
            ->assertSee('data-chart-type="bar"', false)
            ->assertSee('Keuntungan (Rp)')
            ->assertSee('Kerugian (Rp)')
            ->assertSee('Pendapatan Bersih (Rp)');
    }

    public function test_latest_products_widget_shows_newly_added_products(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create([
            'name' => 'Elektronik',
            'slug' => 'elektronik',
        ]);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Headphone Wireless Pro',
            'slug' => 'headphone-wireless-pro',
            'price' => 450000,
            'stock' => 15,
            'is_active' => true,
        ]);

        $this->actingAs($admin);

        Livewire::test(LatestProductsWidget::class)
            ->assertSee('Histori Barang Baru Ditambahkan')
            ->assertSee('Headphone Wireless Pro')
            ->assertSee('Elektronik');
    }
}
