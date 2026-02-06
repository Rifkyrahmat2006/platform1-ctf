<?php

namespace App\Http\Controllers\Admin\Sales;

use App\Http\Controllers\Controller;
use App\Models\Sales\SalesOrder;
use App\Models\Sales\ProductLicense;
use App\Models\Sales\Product;
use App\Models\Sales\Brand;
use App\Models\Sales\ProductCategory;
use App\Models\Sales\LicenseType;
use App\Models\Sales\ProductDocumentation;
use App\Models\Sales\RevenueTransaction;
use App\Services\Sales\RevenueService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * ReportController
 * 
 * Revenue Tracking Concept:
 * ------------------------
 * Revenue is permanently recorded in revenue_transactions table when:
 * - Order status changes to 'running' (for subscriptions)
 * - Order status changes to 'completed' (for lifetime licenses)
 * 
 * For Subscription Licenses (Monthly/Yearly):
 * - Each renewal creates a NEW revenue transaction
 * - Revenue is PERMANENT - not affected by future status changes
 * - Same product can generate multiple revenue records over time
 * 
 * For Lifetime Licenses:
 * - Only ONE revenue transaction is recorded
 * - One-time payment, no recurring charges
 * 
 * Benefits:
 * - Revenue data remains stable even if order status changes to 'pending' or 'overdue'
 * - Customer must pay before admin activates license (status = 'running')
 * - All reports use revenue_transactions for consistent financial data
 */
class ReportController extends Controller
{
    /**
     * Display comprehensive analytical dashboard
     */
    public function index()
    {
        // Use RevenueService for consistent revenue data
        $revenueService = new RevenueService();
        
        // Key Performance Indicators from revenue transactions
        $totalRevenue = $revenueService->getTotalRevenue();
        $totalOrders = SalesOrder::count();
        $completedOrders = RevenueTransaction::distinct('sales_order_id')->count();
        $pendingOrders = SalesOrder::where('status', 'pending')->count();
        $activeProducts = Product::where('is_active', 1)->count();
        
        // Brand and Category Analytics
        $totalBrands = Brand::count();
        $activeBrands = Brand::active()->count();
        $totalCategories = ProductCategory::count();
        $activeCategories = ProductCategory::active()->count();
        
        // License Type Analytics
        $totalLicenseTypes = LicenseType::count();
        $activeLicenseTypes = LicenseType::active()->count();
        
        // Product Documentation
        $totalDocuments = ProductDocumentation::published()->count();
        $documentationCoverage = $this->getDocumentationCoverage();
        
        // License Statistics  
        $activeLicenses = ProductLicense::active()->count();
            
        $totalLicenseSales = RevenueTransaction::count();
            
        $recentLicenseSales = RevenueTransaction::where('transaction_date', '>=', now()->subDays(30))
            ->count();
        
        // Revenue Analytics from revenue transactions
        $monthlyRevenue = $revenueService->getMonthlyRevenue(12);
        $dailyRevenue = $revenueService->getDailyRevenue(30);
        $orderStatusData = $this->getOrderStatusData();
        
        // Product Performance
        $topProducts = $this->getTopSellingProducts();
        $productRevenueData = $this->getProductRevenueData();
        
        // Brand and Category Performance
        $brandPerformance = $this->getBrandPerformance();
        $categoryPerformance = $this->getCategoryPerformance();
        
        // License Analytics
        $licenseTypeDistribution = $this->getLicenseTypeDistribution();
        $licenseTypeRevenue = $this->getLicenseTypeRevenue();
        
        // Documentation Analytics
        $documentationStats = $this->getDocumentationStats();
                
        // Customer Analytics
        $customerGrowth = $this->getCustomerGrowthData();
        $averageOrderValue = $this->getAverageOrderValue();
        
        // Recent Activity
        $recentOrders = SalesOrder::with(['license.product', 'customer'])
            ->latest()
            ->take(10)
            ->get();
        
        // Recent License Sales from revenue transactions
        $recentLicenseActivity = RevenueTransaction::with(['salesOrder.license.product', 'salesOrder.license.licenseType', 'salesOrder.customer'])
            ->orderBy('transaction_date', 'desc')
            ->take(5)
            ->get()
            ->map(function($transaction) {
                return $transaction->salesOrder;
            });
        
        // Growth Rates
        $revenueGrowth = $this->calculateRevenueGrowth();
        $orderGrowth = $this->calculateOrderGrowth();
        
        return view('admin.sales.analytics-index', compact(
            'totalRevenue',
            'totalOrders',
            'completedOrders', 
            'pendingOrders',
            'activeProducts',
            'totalBrands',
            'activeBrands',
            'totalCategories',
            'activeCategories',
            'totalLicenseTypes',
            'activeLicenseTypes',
            'totalDocuments',
            'documentationCoverage',
            'activeLicenses',
            'totalLicenseSales',
            'recentLicenseSales',
            'monthlyRevenue',
            'dailyRevenue',
            'orderStatusData',
            'topProducts',
            'productRevenueData',
            'brandPerformance',
            'categoryPerformance',
            'licenseTypeDistribution',
            'licenseTypeRevenue',
            'documentationStats',
            'customerGrowth',
            'averageOrderValue',
            'recentOrders',
            'recentLicenseActivity',
            'revenueGrowth',
            'orderGrowth'
        ));
    }

    private function getMonthlyRevenueData()
    {
        return SalesOrder::select(
                DB::raw('MONTH(activated_at) as month'),
                DB::raw('YEAR(activated_at) as year'),
                DB::raw('SUM(total_amount) as revenue'),
                DB::raw('COUNT(*) as orders')
            )
            ->where('status', 'running')
            ->whereNotNull('activated_at')
            ->where('activated_at', '>=', now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'period' => Carbon::create($item->year, $item->month)->format('M Y'),
                    'revenue' => (float) $item->revenue,
                    'orders' => $item->orders
                ];
            });
    }

    private function getDailyRevenueData()
    {
        return SalesOrder::select(
                DB::raw('DATE(activated_at) as date'),
                DB::raw('SUM(total_amount) as revenue'),
                DB::raw('COUNT(*) as orders')
            )
            ->where('status', 'running')
            ->whereNotNull('activated_at')
            ->where('activated_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => Carbon::parse($item->date)->format('M d'),
                    'revenue' => (float) $item->revenue,
                    'orders' => $item->orders
                ];
            });
    }

    private function getOrderStatusData()
    {
        return SalesOrder::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status');
    }

    private function getTopSellingProducts($limit = 5)
    {
        return Product::select('tm_products.*', 
                DB::raw('COUNT(revenue_transactions.id) as order_count'), 
                DB::raw('SUM(revenue_transactions.revenue_amount) as total_revenue')
            )
            ->leftJoin('tm_product_licenses', 'tm_products.id', '=', 'tm_product_licenses.product_id')
            ->leftJoin('revenue_transactions as revenue_transactions', 'tm_product_licenses.id', '=', 'revenue_transactions.product_license_id')
            ->whereNotNull('revenue_transactions.id')
            ->groupBy('tm_products.id', 'tm_products.product_code', 'tm_products.slug',  'tm_products.name', 'tm_products.description', 'tm_products.category_id', 'tm_products.brand_id', 'tm_products.version_label', 'tm_products.technology_stack', 'tm_products.dependencies', 'tm_products.is_active', 'tm_products.created_at', 'tm_products.updated_at')
            ->orderBy('total_revenue', 'desc')
            ->limit($limit)
            ->get();
    }

    private function getProductRevenueData()
    {
        return Product::select('tm_products.name', DB::raw('SUM(revenue_transactions.revenue_amount) as revenue'))
            ->leftJoin('tm_product_licenses', 'tm_products.id', '=', 'tm_product_licenses.product_id')
            ->leftJoin('revenue_transactions as revenue_transactions', 'tm_product_licenses.id', '=', 'revenue_transactions.product_license_id')
            ->whereNotNull('revenue_transactions.id')
            ->groupBy('tm_products.id', 'tm_products.name')
            ->orderBy('revenue', 'desc')
            ->limit(6)
            ->get();
    }

    private function getCustomerGrowthData()
    {
        return RevenueTransaction::join('tm_sales_orders', 'revenue_transactions.sales_order_id', '=', 'tm_sales_orders.id')
            ->select(
                DB::raw('DATE(transaction_date) as date'),
                DB::raw('COUNT(DISTINCT tm_sales_orders.customer_email) as customers')
            )
            ->where('transaction_date', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => Carbon::parse($item->date)->format('M d'),
                    'customers' => $item->customers
                ];
            });
    }

    private function getAverageOrderValue()
    {
        $transactions = RevenueTransaction::count();
        return $transactions > 0 ? RevenueTransaction::avg('revenue_amount') : 0;
    }

    private function calculateRevenueGrowth()
    {
        $currentMonth = RevenueTransaction::whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->sum('revenue_amount');
            
        $previousMonth = RevenueTransaction::whereMonth('transaction_date', now()->subMonth()->month)
            ->whereYear('transaction_date', now()->subMonth()->year)
            ->sum('revenue_amount');
            
        if ($previousMonth > 0) {
            return (($currentMonth - $previousMonth) / $previousMonth) * 100;
        }
        
        return $currentMonth > 0 ? 100 : 0;
    }

    private function calculateOrderGrowth()
    {
        $currentMonth = RevenueTransaction::whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->count();
            
        $previousMonth = RevenueTransaction::whereMonth('transaction_date', now()->subMonth()->month)
            ->whereYear('transaction_date', now()->subMonth()->year)
            ->count();
            
        if ($previousMonth > 0) {
            return (($currentMonth - $previousMonth) / $previousMonth) * 100;
        }
        
        return $currentMonth > 0 ? 100 : 0;
    }

    /**
     * Brand Performance Analytics
     */
    private function getBrandPerformance()
    {
        return Brand::select('tm_brands.*', 
                DB::raw('COUNT(DISTINCT products.id) as product_count'),
                DB::raw('COUNT(DISTINCT revenue_transactions.id) as order_count'),
                DB::raw('COALESCE(SUM(revenue_transactions.revenue_amount), 0) as total_revenue')
            )
            ->leftJoin('tm_products as products', 'tm_brands.id', '=', 'products.brand_id')
            ->leftJoin('tm_product_licenses', 'products.id', '=', 'tm_product_licenses.product_id')
            ->leftJoin('revenue_transactions as revenue_transactions', 'tm_product_licenses.id', '=', 'revenue_transactions.product_license_id')
            ->where('tm_brands.is_active', true)
            ->groupBy('tm_brands.id', 'tm_brands.name', 'tm_brands.description', 'tm_brands.is_active', 'tm_brands.created_at', 'tm_brands.updated_at')
            ->orderBy('total_revenue', 'desc')
            ->limit(10)
            ->get();
    }

    /**
     * Category Performance Analytics
     */
    private function getCategoryPerformance()
    {
        return ProductCategory::select('tm_product_categories.*',
                DB::raw('COUNT(DISTINCT products.id) as product_count'),
                DB::raw('COUNT(DISTINCT revenue_transactions.id) as order_count'),
                DB::raw('COALESCE(SUM(revenue_transactions.revenue_amount), 0) as total_revenue')
            )
            ->leftJoin('tm_products as products', 'tm_product_categories.id', '=', 'products.category_id')
            ->leftJoin('tm_product_licenses', 'products.id', '=', 'tm_product_licenses.product_id')
            ->leftJoin('revenue_transactions as revenue_transactions', 'tm_product_licenses.id', '=', 'revenue_transactions.product_license_id')
            ->where('tm_product_categories.is_active', true)
            ->groupBy('tm_product_categories.id', 'tm_product_categories.name', 'tm_product_categories.description', 'tm_product_categories.is_active', 'tm_product_categories.created_at', 'tm_product_categories.updated_at')
            ->orderBy('total_revenue', 'desc')
            ->limit(8)
            ->get();
    }

    /**
     * License Type Distribution
     */
    private function getLicenseTypeDistribution()
    {
        return LicenseType::select('tm_licenses_type.name', 
                DB::raw('COUNT(tm_product_licenses.id) as license_count')
            )
            ->leftJoin('tm_product_licenses', 'tm_licenses_type.id', '=', 'tm_product_licenses.license_type_id')
            ->where('tm_licenses_type.is_active', true)
            ->groupBy('tm_licenses_type.id', 'tm_licenses_type.name')
            ->orderBy('license_count', 'desc')
            ->get()
            ->pluck('license_count', 'name');
    }

    /**
     * License Type Revenue Analytics
     */
    private function getLicenseTypeRevenue()
    {
        return LicenseType::select('tm_licenses_type.name',
                DB::raw('COALESCE(SUM(sales_orders.total_amount), 0) as revenue'),
                DB::raw('COUNT(sales_orders.id) as order_count')
            )
            ->leftJoin('tm_product_licenses', 'tm_licenses_type.id', '=', 'tm_product_licenses.license_type_id')
            ->leftJoin('tm_sales_orders as sales_orders', function($join) {
                $join->on('tm_product_licenses.id', '=', 'sales_orders.product_license_id')
                     ->where('sales_orders.status', '=', 'completed');
            })
            ->where('tm_licenses_type.is_active', true)
            ->groupBy('tm_licenses_type.id', 'tm_licenses_type.name')
            ->orderBy('revenue', 'desc')
            ->get();
    }

    /**
     * Documentation Statistics
     */
    private function getDocumentationStats()
    {
        $stats = [];
        
        // Total documentation by type
        $stats['by_type'] = ProductDocumentation::select('document_type', DB::raw('COUNT(*) as count'))
            ->where('is_published', true)
            ->groupBy('document_type')
            ->pluck('count', 'document_type');
            
        // Documentation coverage per product
        $stats['coverage'] = Product::select('tm_products.name', 
                DB::raw('COUNT(tm_product_documentation.id) as doc_count')
            )
            ->leftJoin('tm_product_documentation', function($join) {
                $join->on('tm_products.id', '=', 'tm_product_documentation.product_id')
                     ->where('tm_product_documentation.is_published', '=', true);
            })
            ->where('tm_products.is_active', 1)
            ->groupBy('tm_products.id', 'tm_products.name')
            ->orderBy('doc_count', 'desc')
            ->limit(10)
            ->get();
            
        // Recent documentation updates
        $stats['recent'] = ProductDocumentation::with('product')
            ->where('is_published', true)
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();
            
        return $stats;
    }

    /**
     * Calculate documentation coverage percentage
     */
    private function getDocumentationCoverage()
    {
        $totalProducts = Product::where('is_active', 1)->count();
        $documentsProducts = Product::whereHas('documentation', function($query) {
            $query->where('is_published', true);
        })->count();
        
        return $totalProducts > 0 ? round(($documentsProducts / $totalProducts) * 100, 1) : 0;
    }

    /**
     * Get comprehensive brand analytics with trends
     */
    private function getBrandTrends()
    {
        return Brand::select('tm_brands.name',
                DB::raw('COUNT(DISTINCT sales_orders.id) as current_month_orders'),
                DB::raw('COUNT(DISTINCT prev_orders.id) as previous_month_orders')
            )
            ->leftJoin('tm_products as products', 'tm_brands.id', '=', 'products.brand_id')
            ->leftJoin('tm_product_licenses', 'products.id', '=', 'tm_product_licenses.product_id')
            ->leftJoin('tm_sales_orders as sales_orders', function($join) {
                $join->on('tm_product_licenses.id', '=', 'sales_orders.product_license_id')
                     ->where('sales_orders.status', '=', 'completed')
                     ->whereMonth('sales_orders.created_at', '=', now()->month)
                     ->whereYear('sales_orders.created_at', '=', now()->year);
            })
            ->leftJoin('tm_sales_orders as prev_orders', function($join) {
                $join->on('tm_product_licenses.id', '=', 'prev_orders.product_license_id')
                     ->where('prev_orders.status', '=', 'completed')
                     ->whereMonth('prev_orders.created_at', '=', now()->subMonth()->month)
                     ->whereYear('prev_orders.created_at', '=', now()->subMonth()->year);
            })
            ->where('tm_brands.is_active', true)
            ->groupBy('tm_brands.id', 'tm_brands.name')
            ->having('current_month_orders', '>', 0)
            ->orderBy('current_month_orders', 'desc')
            ->get()
            ->map(function($brand) {
                $growth = 0;
                if ($brand->previous_month_orders > 0) {
                    $growth = (($brand->current_month_orders - $brand->previous_month_orders) / $brand->previous_month_orders) * 100;
                } elseif ($brand->current_month_orders > 0) {
                    $growth = 100;
                }
                $brand->growth_percentage = round($growth, 1);
                return $brand;
            });
    }
}