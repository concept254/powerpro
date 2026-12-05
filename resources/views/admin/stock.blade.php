@extends('layouts.admin')
@section('title', 'Stock')
@section('content')
<form method="get" class="flex gap-2"><input type="search" name="q" value="{{ $q }}" class="input max-w-xs" placeholder="Find a product"><button class="btn btn-dark" aria-label="Search">{!! icon('search', 'h-4 w-4') !!}</button></form>
<div class="card mt-4 overflow-x-auto">
    <table class="table">
        <thead><tr><th>Product</th><th>SKU</th><th>On hand</th><th>Availability</th><th>Add (+) or remove (-)</th></tr></thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td class="font-semibold">{{ $product->name }}</td><td>{{ $product->sku }}</td><td class="text-lg font-bold">{{ $product->stock_qty }}</td><td>{{ $product->stock_label }}</td>
                    <td>
                        <form method="post" action="{{ route('admin.stock.adjust', $product->id) }}" class="flex gap-2">
                            @csrf
                            <input type="number" name="change" required class="input w-24" placeholder="+/-" aria-label="Change">
                            <input name="note" class="input w-48" placeholder="Reason" aria-label="Reason">
                            <button class="btn btn-light">Apply</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $products->links() }}
<div class="card mt-5 overflow-x-auto">
    <h2 class="p-5 pb-2 font-bold">Recent movements</h2>
    <table class="table">
        <thead><tr><th>Date</th><th>Product</th><th>Change</th><th>Balance</th><th>Reason</th><th>By</th></tr></thead>
        <tbody>
            @forelse ($movements as $movement)
                <tr><td>{{ $movement->created_at->format('j M, H:i') }}</td><td>{{ $movement->product?->name }}</td><td>{{ $movement->change > 0 ? '+' : '' }}{{ $movement->change }}</td><td>{{ $movement->balance }}</td><td>{{ $movement->note }}</td><td>{{ $movement->user?->name }}</td></tr>
            @empty
                <tr><td colspan="6" class="text-slate-500">No stock movements yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
