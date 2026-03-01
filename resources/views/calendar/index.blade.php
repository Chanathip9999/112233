@extends('layouts.app')

@section('title', 'ปฏิทินห้องว่าง')

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">หน้าแรก</a></li>
                    <li class="breadcrumb-item active">ปฏิทินห้องว่าง</li>
                </ol>
            </nav>
            <h2 class="mb-4"><i class="bi bi-calendar3 me-2"></i>ปฏิทินห้องว่าง</h2>
        </div>
    </div>

    <!-- ตัวกรอง -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('calendar.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label for="monthYearPicker" class="form-label">เลือกเดือนและปี</label>
                    <div class="input-group">
                        <input type="text" id="monthYearPicker" name="monthYear" class="form-control" 
                               value="{{ $monthName }} {{ $year + 543 }}" readonly>
                        <button type="button" class="btn btn-outline-secondary" id="clearDate">
                            <i class="bi bi-x"></i>
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="todayDate">
                            <i class="bi bi-calendar-event"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-4">
                    <label for="type" class="form-label">ประเภทห้อง</label>
                    <select name="type" id="type" class="form-select">
                        <option value="all" {{ $roomType === 'all' ? 'selected' : '' }}>ทุกประเภท</option>
                        <option value="air_single" {{ $roomType === 'air_single' ? 'selected' : '' }}>แอร์เตียงเดี่ยว</option>
                        <option value="air_double" {{ $roomType === 'air_double' ? 'selected' : '' }}>แอร์เตียงคู่</option>
                        <option value="fan_single" {{ $roomType === 'fan_single' ? 'selected' : '' }}>พัดลมเตียงเดี่ยว</option>
                        <option value="fan_double" {{ $roomType === 'fan_double' ? 'selected' : '' }}>พัดลมเตียงคู่</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>ค้นหา
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ส่วนแสดงปฏิทิน -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h6 class="mb-0"><i class="bi bi-calendar-check me-2"></i>ปฏิทินห้องว่าง</h6>
        </div>
        <div class="card-body">
            <div id="calendarContainer"></div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const monthYearPicker = document.getElementById('monthYearPicker');
    const typeSelect = document.getElementById('type');
    const calendarContainer = document.getElementById('calendarContainer');
    const clearDateBtn = document.getElementById('clearDate');
    const todayDateBtn = document.getElementById('todayDate');
    
    let currentMonth = {{ $month }};
    let currentYear = {{ $year }};
    let currentType = '{{ $roomType }}';
    
    // ฟังก์ชันโหลดข้อมูลปฏิทิน
    function loadCalendar() {
        const url = currentType !== 'all' 
            ? `/calendar/check-availability?type=${currentType}&month=${currentMonth}&year=${currentYear}`
            : `/calendar/check-availability?month=${currentMonth}&year=${currentYear}`;
            
        console.log('Loading calendar from:', url);
        
        fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Calendar data received:', data);
                renderCalendar(data);
            })
            .catch(error => {
                console.error('Error loading calendar:', error);
                calendarContainer.innerHTML = '<div class="alert alert-danger">ไม่สามารถโหลดข้อมูลปฏิทินได้: ' + error.message + '</div>';
            });
    }
    
    // ฟังก์ชันสร้างตารางปฏิทิน
    function renderCalendar(data) {
        console.log('Rendering calendar with data:', data);
        
        const monthNames = ['มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน', 
                           'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'];
        
        monthYearPicker.value = `${monthNames[currentMonth - 1]} ${currentYear + 543}`;
        
        let html = `
            <table class="table table-bordered table-calendar">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">อา.</th>
                        <th class="text-center">จ.</th>
                        <th class="text-center">อ.</th>
                        <th class="text-center">พ.</th>
                        <th class="text-center">พฤ.</th>
                        <th class="text-center">ศ.</th>
                        <th class="text-center">ส.</th>
                    </tr>
                </thead>
                <tbody>
        `;
        
        const firstDay = data.firstDay;
        const daysInMonth = data.daysInMonth;
        const today = new Date();
        
        let dayCount = 1;
        
        for (let week = 0; week < 6; week++) {
            html += '<tr>';
            
            for (let day = 0; day < 7; day++) {
                if (week === 0 && day < firstDay - 1) {
                    html += '<td class="calendar-cell empty"></td>';
                } else if (dayCount > daysInMonth) {
                    html += '<td class="calendar-cell empty"></td>';
                } else {
                    const dateStr = `${currentYear}-${String(currentMonth).padStart(2, '0')}-${String(dayCount).padStart(2, '0')}`;
                    const dayData = data.days[dayCount];
                    const isToday = today.getFullYear() === currentYear && 
                                  today.getMonth() + 1 === currentMonth && 
                                  today.getDate() === dayCount;
                    
                    let cellClass = 'calendar-cell';
                    let dayContent = `<div class="calendar-day-content">
                        <div class="calendar-day-number">${dayCount}</div>
                    `;
                    
                    if (dayData && dayData.rooms) {
                        let hasAvailableRoom = false;
                        let roomPrices = [];
                        
                        for (const roomId in dayData.rooms) {
                            if (dayData.rooms[roomId].available) {
                                hasAvailableRoom = true;
                                // เก็บราคาห้องที่ว่าง
                                if (dayData.rooms[roomId].room && dayData.rooms[roomId].room.price) {
                                    roomPrices.push(dayData.rooms[roomId].room.price);
                                }
                            }
                        }
                        
                        if (hasAvailableRoom) {
                            cellClass += ' available';
                            // แสดงราคาที่ต่ำที่สุดถ้ามีหลายราคา
                            if (roomPrices.length > 0) {
                                const minPrice = Math.min(...roomPrices);
                                const maxPrice = Math.max(...roomPrices);
                                if (minPrice !== maxPrice) {
                                    dayContent += `<div class="price-range">${minPrice}-${maxPrice} บาท</div>`;
                                } else {
                                    dayContent += `<div class="price">${minPrice} บาท</div>`;
                                }
                            }
                        } else {
                            cellClass += ' has-booking';
                            dayContent += '<div class="booking-status"><i class="bi bi-x-circle-fill"></i><small>จองแล้ว</small></div>';
                        }
                    } else {
                        // ถ้าไม่มีข้อมูล ให้ถือว่าว่าง
                        cellClass += ' available';
                    }
                    
                    if (isToday) {
                        cellClass += ' today';
                    }
                    if (day === 0 || day === 6) {
                        cellClass += ' weekend';
                    }
                    
                    html += `
                        <td class="${cellClass}" data-date="${dateStr}">
                            ${dayContent}
                            </div>
                        </td>
                    `;
                    dayCount++;
                }
            }
            
            html += '</tr>';
            
            if (dayCount > daysInMonth) {
                break;
            }
        }
        
        html += `
                </tbody>
            </table>
        `;
        
        calendarContainer.innerHTML = html;
        
        // เพิ่ม Event Listeners สำหรับวันที่ว่าง
        document.querySelectorAll('.calendar-cell.available').forEach(cell => {
            cell.addEventListener('click', function() {
                const date = this.dataset.date;
                const [year, month, day] = date.split('-');
                
                // สร้าง URL สำหรับหน้าจองห้องโดยกรองประเภทและวันที่
                let bookingUrl = `/booking/create?`;
                const params = new URLSearchParams();
                
                // หากเลือกประเภทห้อง
                if (currentType !== 'all') {
                    bookingUrl += `type/${currentType}`;
                } else {
                    // หากไม่เลือกประเภท ให้เลือกห้องแรกที่ว่าง
                    const firstRoom = data.rooms && data.rooms[day] && data.rooms[day][Object.keys(data.rooms[day])[0]];
                    if (firstRoom && firstRoom.room) {
                        params.set('room_id', firstRoom.room.id);
                    }
                }
                
                params.set('check_in_date', date);
                
                // คำนวณวันถัดไป
                const nextDay = new Date(year, month - 1, parseInt(day) + 1);
                params.set('check_out_date', nextDay.toISOString().split('T')[0]);
                
                if (params.toString()) {
                    bookingUrl += '?' + params.toString();
                }
                
                // ไปที่หน้าจองห้อง
                window.location.href = bookingUrl;
            });
        });
    }
    
    // Event Listeners
    document.querySelector('form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // ดึงค่าจากฟอร์ม
        const formData = new FormData(this);
        const typeValue = formData.get('type');
        
        // อัปเดตค่าประเภท
        currentType = typeValue || 'all';
        
        console.log('Form submitted with type:', currentType);
        
        // โหลดปฏิทินใหม่
        loadCalendar();
    });
    
    clearDateBtn.addEventListener('click', function() {
        currentMonth = new Date().getMonth() + 1;
        currentYear = new Date().getFullYear();
        currentType = 'all';
        typeSelect.value = 'all';
        loadCalendar();
    });
    
    todayDateBtn.addEventListener('click', function() {
        currentMonth = new Date().getMonth() + 1;
        currentYear = new Date().getFullYear();
        loadCalendar();
    });
    
    // โหลดปฏิทินครั้งแรก
    loadCalendar();
});
</script>
@endpush
</div>
@endsection

@section('styles')
<style>
.table-calendar {
    margin: 0;
}

.table-calendar th {
    border: 1px solid #dee2e6;
    padding: 12px 8px;
    font-weight: bold;
    font-size: 0.9rem;
    background-color: #f8f9fa;
}

.calendar-header-sun,
.calendar-header-sat {
    background-color: #e9ecef !important;
    color: #6c757d;
}

.calendar-cell {
    width: 14.28%;
    height: 80px;
    vertical-align: top;
    border: 1px solid #dee2e6;
    padding: 4px;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
}

.calendar-cell.empty {
    background-color: #f8f9fa;
    cursor: default;
}

.calendar-cell.available {
    background-color: white;
}

.calendar-cell.available:hover {
    background-color: #e8f5e8;
    transform: scale(1.02);
}

.calendar-cell.has-booking {
    background-color: #f8d7da;
    color: #721c24;
}

.calendar-cell.has-booking:hover {
    background-color: #f5c6cb;
}

.calendar-cell.today {
    background-color: #e3f2fd !important;
    box-shadow: inset 0 0 0 2px #2196f3;
    z-index: 1;
}

.calendar-day-content {
    height: 100%;
    display: flex;
    flex-direction: column;
}

.calendar-day-number {
    font-weight: bold;
    font-size: 1rem;
    margin-bottom: 4px;
}

.booking-status {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    flex-grow: 1;
    font-size: 0.7rem;
    text-align: center;
}

.booking-status i {
    color: #dc3545;
    font-size: 1rem;
    margin-bottom: 2px;
}

.price {
    font-size: 0.8rem;
    font-weight: bold;
    color: #28a745;
    background-color: rgba(40, 167, 69, 0.1);
    padding: 2px 4px;
    border-radius: 3px;
    margin-top: 2px;
}

.price-range {
    font-size: 0.8rem;
    font-weight: bold;
    color: #fd7e14;
    background-color: rgba(253, 126, 20, 0.1);
    padding: 2px 4px;
    border-radius: 3px;
    margin-top: 2px;
}

.calendar-cell-preview {
    width: 40px;
    height: 30px;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    display: inline-block;
    vertical-align: middle;
}

.calendar-cell-preview.available {
    background-color: white;
}

.calendar-cell-preview.has-booking {
    background-color: #f8d7da;
}

@media (max-width: 768px) {
    .calendar-cell {
        height: 60px;
        padding: 2px;
    }
    
    .calendar-day-number {
        font-size: 0.9rem;
    }
    
    .booking-status {
        font-size: 0.6rem;
    }
    
    .booking-status i {
        font-size: 0.8rem;
    }
    
    .table-calendar th {
        padding: 8px 4px;
        font-size: 0.8rem;
    }
}

@media (max-width: 576px) {
    .calendar-cell {
        height: 50px;
        padding: 1px;
    }
    
    .calendar-day-number {
        font-size: 0.8rem;
    }
    
    .booking-status {
        font-size: 0.5rem;
    }
    
    .booking-status i {
        font-size: 0.6rem;
    }
    
    .table-calendar th {
        padding: 6px 2px;
        font-size: 0.7rem;
    }
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // สร้าง Flatpickr Date Picker แบบ Month/Year เท่านั้น
    const picker = flatpickr("#monthYearPicker", {
        locale: "th",
        plugins: [
            new monthSelectPlugin({
                shorthand: true,
                dateFormat: "F Y",
                altFormat: "F Y",
                theme: "material_blue"
            })
        ],
        defaultDate: new Date({{ $year }}, {{ $month - 1 }}, 1),
        onChange: function(selectedDates, dateStr, instance) {
            if (selectedDates.length > 0) {
                const date = selectedDates[0];
                const month = date.getMonth() + 1;
                const year = date.getFullYear();
                
                // สร้าง URL ใหม่และ redirect
                const url = new URL(window.location);
                url.searchParams.set('month', month);
                url.searchParams.set('year', year);
                url.searchParams.delete('monthYear');
                
                window.location.href = url.toString();
            }
        }
    });
    
    // ปุ่ม Clear
    document.getElementById('clearDate').addEventListener('click', function() {
        picker.clear();
    });
    
    // ปุ่ม Today
    document.getElementById('todayDate').addEventListener('click', function() {
        const today = new Date();
        picker.setDate(today);
        
        // Redirect ไปเดือนปัจจุบัน
        const url = new URL(window.location);
        url.searchParams.set('month', today.getMonth() + 1);
        url.searchParams.set('year', today.getFullYear());
        url.searchParams.delete('monthYear');
        
        window.location.href = url.toString();
    });
    
    // ปุ่มเปลี่ยนเดือน
    document.getElementById('prevMonth').addEventListener('click', function() {
        changeMonth(-1);
    });
    
    document.getElementById('nextMonth').addEventListener('click', function() {
        changeMonth(1);
    });
    
    document.getElementById('todayBtn').addEventListener('click', function() {
        const today = new Date();
        const url = new URL(window.location);
        url.searchParams.set('month', today.getMonth() + 1);
        url.searchParams.set('year', today.getFullYear());
        window.location.href = url.toString();
    });
    
    function changeMonth(direction) {
        const currentMonth = {{ $month }};
        const currentYear = {{ $year }};
        
        let newMonth = currentMonth + direction;
        let newYear = currentYear;
        
        if (newMonth < 1) {
            newMonth = 12;
            newYear--;
        } else if (newMonth > 12) {
            newMonth = 1;
            newYear++;
        }
        
        const url = new URL(window.location);
        url.searchParams.set('month', newMonth);
        url.searchParams.set('year', newYear);
        window.location.href = url.toString();
    }
    
    // ทำให้วันนี้โดดเด่น
    const today = new Date().toISOString().split('T')[0];
    const todayElement = document.querySelector(`[data-date="${today}"]`);
    if (todayElement) {
        todayElement.classList.add('today');
    }
    
    // คลิกที่วันที่ว่างเพื่อไปหน้าจอง
    document.querySelectorAll('.calendar-cell.available').forEach(element => {
        element.addEventListener('click', function() {
            const date = this.dataset.date;
            window.location.href = `{{ route('home') }}?date=${date}`;
        });
    });
    
    // คลิกที่วันที่จองแล้วเพื่อแสดงข้อมูล
    document.querySelectorAll('.calendar-cell.has-booking').forEach(element => {
        element.addEventListener('click', function() {
            const date = this.dataset.date;
            alert(`วันที่ ${date} มีการจองแล้ว`);
        });
    });
    
    // อัปเดตสถิติเดือนนี้
    updateMonthStats();
    
    // Auto-refresh ทุก 30 วินาทีสำหรับ real-time
    setInterval(updateMonthStats, 30000);
});

function updateMonthStats() {
    const available = document.querySelectorAll('.calendar-cell.available').length;
    const booked = document.querySelectorAll('.calendar-cell.has-booking').length;
    
    document.getElementById('available-count').textContent = available;
    document.getElementById('booked-count').textContent = booked;
}
</script>
@endsection
