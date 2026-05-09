@extends('layouts.app')

@section('title', 'Manage Drivers')

@section('content')
<div class="py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Manage Drivers</h1>
                <button onclick="openAddDriverModal()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl transition shadow">
                    <i class="fas fa-plus mr-2"></i> Add Driver
                </button>
            </div>

            <!-- Drivers Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vehicle</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">License Plate</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($drivers as $driver)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">{{ $driver->user->name ?? $driver->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $driver->user->email ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $driver->phone ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $driver->vehicle_model ?? 'N/A' }} ({{ $driver->color ?? '' }})</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $driver->license_plate ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs rounded-full font-medium 
                                    {{ $driver->status == 'online' ? 'bg-green-100 text-green-800' : ($driver->status == 'busy' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                                    {{ ucfirst($driver->status ?? 'offline') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <button onclick="openEditDriverModal({{ $driver->id }})" class="text-blue-600 hover:text-blue-800 mr-2">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <form method="POST" action="{{ route('admin.drivers.destroy', $driver) }}" class="inline" onsubmit="return confirm('Delete this driver?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-400">No drivers found. Click "Add Driver" to create one.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $drivers->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Driver Modal -->
<div id="driverModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-white border-b border-gray-100 px-6 py-4 flex justify-between items-center">
            <h3 id="modalTitle" class="text-xl font-bold text-gray-800">Add Driver</h3>
            <button onclick="closeDriverModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
        </div>
        <form id="driverForm" method="POST" action="" class="p-6 space-y-4">
            @csrf
            <div id="methodField"></div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Full Name *</label>
                <input type="text" name="name" id="driverName" required class="w-full mt-1 rounded-xl border-gray-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Email *</label>
                <input type="email" name="email" id="driverEmail" required class="w-full mt-1 rounded-xl border-gray-300">
            </div>
            <div id="passwordField">
                <label class="block text-sm font-medium text-gray-700">Password *</label>
                <input type="password" name="password" id="driverPassword" class="w-full mt-1 rounded-xl border-gray-300">
                <p class="text-xs text-gray-500 mt-1">Leave blank to keep current password (when editing)</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Phone *</label>
                <input type="text" name="phone" id="driverPhone" required class="w-full mt-1 rounded-xl border-gray-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Vehicle Model *</label>
                <input type="text" name="vehicle_model" id="driverVehicleModel" required class="w-full mt-1 rounded-xl border-gray-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">License Plate *</label>
                <input type="text" name="license_plate" id="driverLicensePlate" required class="w-full mt-1 rounded-xl border-gray-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Color</label>
                <input type="text" name="color" id="driverColor" class="w-full mt-1 rounded-xl border-gray-300">
            </div>
            <div id="statusField" style="display: none;">
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status" id="driverStatus" class="w-full mt-1 rounded-xl border-gray-300">
                    <option value="online">Online</option>
                    <option value="offline">Offline</option>
                    <option value="busy">Busy</option>
                </select>
            </div>
            <div class="flex justify-end gap-3 pt-4">
                <button type="button" onclick="closeDriverModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-xl hover:bg-gray-300">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700">Save Driver</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openAddDriverModal() {
        document.getElementById('modalTitle').innerText = 'Add Driver';
        document.getElementById('driverForm').action = '{{ route("admin.drivers.store") }}';
        document.getElementById('methodField').innerHTML = '';
        document.getElementById('passwordField').style.display = 'block';
        document.getElementById('passwordField').querySelector('p').innerHTML = 'Leave blank to keep current password (when editing)';
        document.getElementById('statusField').style.display = 'none';
        document.getElementById('driverForm').reset();
        document.getElementById('driverModal').classList.remove('hidden');
        document.getElementById('driverModal').classList.add('flex');
    }

    function openEditDriverModal(driverId) {
        fetch(`/admin/drivers/${driverId}/edit-json`)
            .then(response => response.json())
            .then(driver => {
                document.getElementById('modalTitle').innerText = 'Edit Driver';
                document.getElementById('driverForm').action = `/admin/drivers/${driverId}`;
                document.getElementById('methodField').innerHTML = '<input type="hidden" name="_method" value="PUT">';
                document.getElementById('passwordField').style.display = 'block';
                document.getElementById('statusField').style.display = 'block';
                
                document.getElementById('driverName').value = driver.user.name;
                document.getElementById('driverEmail').value = driver.user.email;
                document.getElementById('driverPhone').value = driver.phone;
                document.getElementById('driverVehicleModel').value = driver.vehicle_model;
                document.getElementById('driverLicensePlate').value = driver.license_plate;
                document.getElementById('driverColor').value = driver.color || '';
                document.getElementById('driverStatus').value = driver.status;
                document.getElementById('driverPassword').value = '';
                
                document.getElementById('driverModal').classList.remove('hidden');
                document.getElementById('driverModal').classList.add('flex');
            })
            .catch(() => {
                window.location.href = `/admin/drivers/${driverId}/edit`;
            });
    }

    function closeDriverModal() {
        document.getElementById('driverModal').classList.add('hidden');
        document.getElementById('driverModal').classList.remove('flex');
    }

    window.onclick = function(event) {
        const modal = document.getElementById('driverModal');
        if (event.target === modal) {
            closeDriverModal();
        }
    }
</script>
@endpush
@endsection