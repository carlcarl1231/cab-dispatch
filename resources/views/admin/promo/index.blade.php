@extends('layouts.app')

@section('title', 'Promo Codes')

@section('content')
<div class="animate-fade-in">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Promo Codes</h1>
        <a href="{{ route('admin.promo.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl"><i class="fas fa-plus mr-2"></i> Add Promo</a>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50"><tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Value</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Min Spend</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Used/Limit</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Expires</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr></thead>
            <tbody>
                @forelse($promoCodes as $promo)
                <tr>
                    <td class="px-6 py-4 font-mono">{{ $promo->code }}</td>
                    <td class="px-6 py-4 capitalize">{{ $promo->type }}</td>
                    <td class="px-6 py-4">{{ $promo->type === 'fixed' ? '₱'.$promo->value : $promo->value.'%' }}</td>
                    <td class="px-6 py-4">{{ $promo->min_spend ? '₱'.$promo->min_spend : '-' }}</td>
                    <td class="px-6 py-4">{{ $promo->used_count }} / {{ $promo->usage_limit ?? '∞' }}</td>
                    <td class="px-6 py-4">{{ $promo->expires_at ? date('Y-m-d', strtotime($promo->expires_at)) : 'Never' }}</td>
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.promo.edit', $promo) }}" class="text-blue-600 mr-2"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.promo.destroy', $promo) }}" method="POST" class="inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button type="submit" class="text-red-600"><i class="fas fa-trash"></i></button></form>
                    </td>
                </tr>
                @empty <tr><td colspan="7" class="px-6 py-8 text-center text-gray-400">No promo codes. <a href="{{ route('admin.promo.create') }}" class="text-indigo-600">Create one</a>.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $promoCodes->links() }}
</div>
@endsection