<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Customer;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers     = User::count();
        $totalCustomers = Customer::count();

        // Customers per month (last 6 months)
        $customersByMonth = Customer::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        $months = [];
        $counts = [];
        for ($i = 5; $i >= 0; $i--) {
            $date     = now()->subMonths($i);
            $months[] = $date->format('M');
            $counts[] = $customersByMonth->get($date->month)->count ?? 0;
        }

        // Customers by type
        $typeLabels = Customer::selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->pluck('count', 'type')
            ->toArray();

        return view('dashboard.index', compact(
            'totalUsers',
            'totalCustomers',
            'months',
            'counts',
            'typeLabels'
        ));
    }
}
?>