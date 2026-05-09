@extends('layouts.app')

@section('title', 'Create Promo Code')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <h1 class="text-2xl font-bold mb-6">Create Promo Code</h1>
        <form method="POST" action="{{ route('admin.promo.store') }}">
            @csrf
            <div class="space-y-4">
                <div><label class="block text-sm font-medium">Code *</label><input type="text" name="code" required class="w-full rounded-xl border-gray-300"></div>
                <div><label class="block text-sm font-medium">Type *</label><select name="type" required class="w-full rounded-xl border-gray-300"><option value="percentage">Percentage (%)</option><option value="fixed">Fixed (?)</option></select></div>
                <div><label class="block text-sm font-medium">Value *</label><input type="number" step="0.01" name="value" required class="w-full rounded-xl"></div>
                <div><label class="block text-sm font-medium">Minimum Spend (optional)</label><input type="number" step="0.01" name="min_spend" class="w-full rounded-xl"></div>
                <div><label class="block text-sm font-medium">Usage Limit (optional)</label><input type="number" name="usage_limit" class="w-full rounded-xl"></div>
                <div><label class="block text-sm font-medium">Expires At (optional)</label><input type="date" name="expires_at" class="w-full rounded-xl"></div>
                <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-xl">Create</button>
            </div>
        </form>
    </div>
</div>
@endsection