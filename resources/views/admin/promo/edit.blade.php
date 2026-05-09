@extends('layouts.app')

@section('title', 'Edit Promo Code')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <h1 class="text-2xl font-bold mb-6">Edit Promo Code</h1>
        <form method="POST" action="{{ route('admin.promo.update', ?promo) }}">
            @csrf @method('PUT')
            <div class="space-y-4">
                <div><label>Code *</label><input type="text" name="code" value="{{ ?promo->code }}" required class="w-full rounded-xl"></div>
                <div><label>Type *</label><select name="type" class="w-full rounded-xl"><option value="percentage" {{ ?promo->type=='percentage' ? 'selected' : '' }}>Percentage</option><option value="fixed" {{ ?promo->type=='fixed' ? 'selected' : '' }}>Fixed</option></select></div>
                <div><label>Value *</label><input type="number" step="0.01" name="value" value="{{ ?promo->value }}" required class="w-full rounded-xl"></div>
                <div><label>Min Spend</label><input type="number" step="0.01" name="min_spend" value="{{ ?promo->min_spend }}" class="w-full rounded-xl"></div>
                <div><label>Usage Limit</label><input type="number" name="usage_limit" value="{{ ?promo->usage_limit }}" class="w-full rounded-xl"></div>
                <div><label>Expires At</label><input type="date" name="expires_at" value="{{ ?promo->expires_at?->format('Y-m-d') }}" class="w-full rounded-xl"></div>
                <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-xl">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
