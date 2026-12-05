<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Subscriber;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $todo = [];
        $values = Setting::values();
        foreach (['phone' => 'phone number', 'whatsapp_number' => 'WhatsApp number', 'email' => 'public email address', 'address' => 'street address', 'notify_email' => 'enquiry notification email'] as $key => $label) {
            $value = (string) ($values[$key] ?? '');
            if ($value === '' || str_contains($value, 'example.com') || str_contains($value, '000 000') || str_contains($value, '27000000000') || str_contains($value, '[')) {
                $todo[] = "Set your real {$label}";
            }
        }

        $months = collect(range(5, 0))->map(function (int $back) {
            $start = now()->startOfMonth()->subMonths($back);

            return ['label' => $start->format('M'), 'count' => Enquiry::whereBetween('created_at', [$start, $start->copy()->endOfMonth()])->count()];
        });

        return view('admin.dashboard', [
            'stats' => [
                ['New enquiries', Enquiry::where('status', 'new')->count(), 'inbox', route('admin.enquiries.index', ['status' => 'new'])],
                ['Products', Product::count(), 'package', route('admin.resource.index', 'products')],
                ['Units in stock', (int) Product::sum('stock_qty'), 'boxes', route('admin.stock.index')],
                ['Subscribers', Subscriber::where('is_active', true)->count(), 'at-sign', route('admin.subscribers.index')],
                ['Registered users', User::count(), 'users', null],
                ['Open quote value', money(Enquiry::whereIn('status', ['new', 'contacted', 'quoted'])->sum('total')), 'download', route('admin.enquiries.index')],
            ],
            'months' => $months,
            'recent' => Enquiry::latest()->take(8)->get(),
            'lowStock' => Product::active()->where('stock_status', 'in_stock')->where('stock_qty', '<=', 2)->orderBy('stock_qty')->take(8)->get(),
            'todo' => $todo,
        ]);
    }
}
