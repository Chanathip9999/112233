    @extends('admin.layouts.app')

    @section('title', 'Dashboard')

    @section('content')
        <!-- Tenants Tab -->

        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">จัดการผู้เข้าพัก</h2>
                <button onclick="showAddTenantModal()"
                     class="bg-gradient-to-r from-purple-600 to-blue-600 text-white px-6 py-3 rounded-lg hover:shadow-lg transition-all">
                    ➕ เพิ่มผู้เข้าพัก
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full" id="tenants-table">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ชื่อ-นามสกุล</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">เบอร์โทร</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ห้อง</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">วันเข้าพัก</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">สถานะ</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="tenants-tbody"></tbody>
                </table>
            </div>
        </div>
    @endsection
