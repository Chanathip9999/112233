@extends('admin.layouts.app')

@section('title', 'จัดการห้องพัก')

@section('content')
    <!-- Bookings Tab -->
    <div class="tab-content">
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-2xl font-bold mb-6 text-gray-800">จอง/เช็คอิน/เช็คเอาท์</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="border-2 border-green-500 rounded-xl p-6 hover:shadow-lg transition-all cursor-pointer">
                    <div class="text-center">
                        <div class="text-5xl mb-4">📅</div>
                        <h3 class="text-xl font-bold text-green-600">จองห้องพัก</h3>
                        <p class="text-gray-600 mt-2">จองห้องล่วงหน้า</p>
                    </div>
                </div>
               <div
    onclick="window.location='{{ route('admin.check-in') }}'"
    class="border-2 border-blue-500 rounded-xl p-6 hover:shadow-lg transition-all cursor-pointer"
>
    <div class="text-center">
        <div class="text-5xl mb-4">✅</div>
        <h3 class="text-xl font-bold text-blue-600">เช็คอิน</h3>
        <p class="text-gray-600 mt-2">ผู้เข้าพักเข้าห้อง</p>
    </div>
</div>

                <div class="border-2 border-red-500 rounded-xl p-6 hover:shadow-lg transition-all cursor-pointer">
                    <div class="text-center">
                        <div class="text-5xl mb-4">🚪</div>
                        <h3 class="text-xl font-bold text-red-600">เช็คเอาท์</h3>
                        <p class="text-gray-600 mt-2">ผู้เข้าพักออกจากห้อง</p>
                    </div>
                </div>
            </div>

            <div class="border-t pt-6">
                <h3 class="text-xl font-bold mb-4">ประวัติการจอง/เช็คอิน/เช็คเอาท์</h3>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">วันที่</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ประเภท</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ห้อง</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ผู้เข้าพัก</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">รายละเอียด</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="rooms-list">
        <!-- ห้องจะถูกโหลดด้วย JS -->
    </div> --}}
@endsection
