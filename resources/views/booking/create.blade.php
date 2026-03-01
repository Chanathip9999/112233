@extends('layouts.app')

@section('title', 'จองห้อง ' . $room->name_room)

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-12">
            <!-- Breadcrumb navigation - แสดงเส้นทางการนำทาง -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">หน้าแรก</a></li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('rooms.type', $room->type) }}">{{ $room->type_label }}</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('rooms.show', $room) }}">ห้อง {{ $room->name_room }}</a>
                    </li>
                    <li class="breadcrumb-item active">จองห้อง</li>
                </ol>
            </nav>
            <h2 class="mb-4"><i class="bi bi-person-plus me-2"></i>จองห้อง {{ $room->name_room }}</h2>
        </div>
    </div>

    <div class="row">
        <!-- ฟอร์มการจองห้อง -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-person-plus me-2"></i>ข้อมูลการจอง</h5>
                </div>
                <div class="card-body">
                    <!-- ฟอร์มสำหรับกรอกข้อมูลการจอง -->
                    <form action="{{ route('booking.store') }}" method="POST">
                        @csrf
                        
                        <!-- ซ่อน ID ของห้องที่กำลังจอง -->
                        <input type="hidden" name="room_id" value="{{ $room->id }}">
                        
                        <!-- ข้อมูลส่วนตัวลูกค้า -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="customer_name" class="form-label">ชื่อ-นามสกุล <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('customer_name') is-invalid @enderror" 
                                       id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required>
                                @error('customer_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="customer_phone" class="form-label">เบอร์โทรศัพท์ <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control @error('customer_phone') is-invalid @enderror" 
                                       id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" required>
                                @error('customer_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- อีเมลลูกค้า -->
                        <div class="mb-3">
                            <label for="customer_email" class="form-label">อีเมล <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('customer_email') is-invalid @enderror" 
                                   id="customer_email" name="customer_email" value="{{ old('customer_email') }}" required>
                            @error('customer_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- วันที่เช็คอินและเช็คเอาท์พร้อมปุ่มปฏิทิน -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="check_in_date" class="form-label">วันที่เช็คอิน <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="date" class="form-control @error('check_in_date') is-invalid @enderror" 
                                           id="check_in_date" name="check_in_date" value="{{ old('check_in_date', $checkIn ?? '') }}" 
                                           min="{{ date('Y-m-d') }}" required>
                                    <!-- ปุ่มเปิดปฏิทินเพื่อดูวันว่าง -->
                                    <button type="button" class="btn btn-outline-secondary" id="showCalendarBtn">
                                        <i class="bi bi-calendar3"></i>
                                    </button>
                                </div>
                                @error('check_in_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="check_out_date" class="form-label">วันที่เช็คเอาท์ <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="date" class="form-control @error('check_out_date') is-invalid @enderror" 
                                           id="check_out_date" name="check_out_date" value="{{ old('check_out_date', $checkOut ?? '') }}" 
                                           min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                                    <!-- ปุ่มเปิดปฏิทิน (เหมือนกัน) -->
                                    <button type="button" class="btn btn-outline-secondary" id="showCalendarBtn2">
                                        <i class="bi bi-calendar3"></i>
                                    </button>
                                </div>
                                @error('check_out_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- ปฏิทินแสดงวันว่างของห้องนี้ -->
                        <div class="row">
                            <div class="col-12">
                                <!-- ปฏิทินซ่อนอยู่ จะแสดงเมื่อคลิกปุ่มปฏิทิน -->
                                <div class="card mt-3" id="availabilityCalendar" style="display: none;">
                                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0">
                                            <i class="bi bi-calendar-check me-2"></i>ปฏิทินห้องว่าง - ห้อง {{ $room->name_room }} ({{ $room->type_label }})
                                        </h6>
                                        <!-- ปุ่มปิดปฏิทิน -->
                                        <button type="button" class="btn btn-outline-light btn-sm" id="closeCalendarBtn">
                                            <i class="bi bi-x"></i>
                                        </button>
                                    </div>
                                    <div class="card-body p-0">
                                        <!-- ส่วนหัวปฏิทินสำหรับสลับเดือน -->
                                        <div class="calendar-navigation p-3 border-bottom">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <button type="button" class="btn btn-sm btn-outline-primary" id="prevMonthBtn">
                                                    <i class="bi bi-chevron-left"></i>
                                                </button>
                                                <h6 class="mb-0" id="calendarTitle">กุมภาพันธ์ 2026</h6>
                                                <button type="button" class="btn btn-sm btn-outline-primary" id="nextMonthBtn">
                                                    <i class="bi bi-chevron-right"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <!-- ตำแหน่งที่จะแสดงตารางปฏิทิน -->
                                        <div id="calendarContainer"></div>
                                        <!-- คำอธิบายสีปฏิทิน -->
                                        <div class="p-3 border-top">
                                            <div class="row text-center">
                                                <div class="col-md-4">
                                                    <div class="d-flex align-items-center justify-content-center mb-2">
                                                        <div class="calendar-cell-preview available me-2"></div>
                                                        <small>วันว่าง (สามารถจองได้)</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="d-flex align-items-center justify-content-center mb-2">
                                                        <div class="calendar-cell-preview has-booking me-2"></div>
                                                        <small>วันที่จองแล้ว</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="d-flex align-items-center justify-content-center mb-2">
                                                        <div class="calendar-cell-preview today me-2"></div>
                                                        <small>วันนี้</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- ปุ่มส่งฟอร์มการจอง -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary-custom btn-lg">
                                <i class="bi bi-calendar-check me-2"></i>ดำเนินการจอง
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- ส่วนสรุปข้อมูลการจอง -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>สรุปการจอง</h6>
                </div>
                <div class="card-body">
                    <!-- ข้อมูลห้องที่เลือก -->
                    <div class="mb-3">
                        <h6>ห้อง {{ $room->name_room }} - {{ $room->type_label }}</h6>
                        <p class="text-muted small mb-1">{{ $room->description }}</p>
                    </div>
                    
                    <hr>
                    
                    <!-- ราคาห้อง -->
                    <div class="d-flex justify-content-between mb-2">
                        <span>ราคาต่อคืน:</span>
                        <span>{{ number_format($room->price) }} บาท</span>
                    </div>
                    
                    <!-- จำนวนคืน (คำนวณจาก JavaScript) -->
                    <div class="d-flex justify-content-between mb-2">
                        <span>จำนวนคืน:</span>
                        <span id="nights">-</span>
                    </div>
                    
                    <hr>
                    
                    <!-- ราคารวม -->
                    <div class="d-flex justify-content-between fw-bold">
                        <span>รวมทั้งหมด:</span>
                        <span class="text-primary" id="total_price">-</span>
                    </div>
                </div>
            </div>
            
            <!-- ข้อความแนะนำ -->
            <div class="alert alert-info mt-3">
                <i class="bi bi-info-circle me-2"></i>
                <small>หลังกดปุ่ม "ดำเนินการจอง" ระบบจะนำทางไปยังหน้าชำระเงิน</small>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ดึงองค์ประกอบที่จำเป็นต้องใช้งาน
    const checkInInput = document.getElementById('check_in_date');
    const checkOutInput = document.getElementById('check_out_date');
    const nightsSpan = document.getElementById('nights');
    const totalPriceSpan = document.getElementById('total_price');
    const roomPrice = {{ $room->price }}; // ราคาห้องจาก Controller
    const roomId = {{ $room->id }}; // ID ห้องที่กำลังจอง
    
    // องค์ประกอบของปฏิทิน
    const showCalendarBtn = document.getElementById('showCalendarBtn');
    const showCalendarBtn2 = document.getElementById('showCalendarBtn2');
    const availabilityCalendar = document.getElementById('availabilityCalendar');
    const closeCalendarBtn = document.getElementById('closeCalendarBtn');
    const calendarContainer = document.getElementById('calendarContainer');
    
    // กำหนดค่าเริ่มต้นของเดือนและปีปัจจุบัน
    let currentMonth = new Date().getMonth() + 1;
    let currentYear = new Date().getFullYear();
    
    // ฟังก์ชันคำนวณราคาห้องพัก
    function calculatePrice() {
        const checkIn = new Date(checkInInput.value);
        const checkOut = new Date(checkOutInput.value);
        
        // ตรวจสอบว่ามีวันที่ครบถ้วนและวันเช็คเอาท์มากกว่าวันเช็คอิน
        if (checkIn && checkOut && checkOut > checkIn) {
            // คำนวณจำนวนคืน (1 วัน = 24 ชั่วโมง)
            const nights = Math.ceil((checkOut - checkIn) / (1000 * 60 * 60 * 24));
            const totalPrice = nights * roomPrice;
            
            // แสดงผลลัพธ์
            nightsSpan.textContent = nights + ' คืน';
            totalPriceSpan.textContent = number_format(totalPrice) + ' บาท';
        } else {
            // ถ้ายังไม่มีข้อมูลให้แสดง -
            nightsSpan.textContent = '-';
            totalPriceSpan.textContent = '-';
        }
    }
    
    // ฟังก์ชันโหลดข้อมูลปฏิทินจาก Server
    function loadCalendar() {
        console.log('Loading calendar for room:', roomId, 'month:', currentMonth, 'year:', currentYear);
        
        // ส่ง Request ไปยัง API เพื่อดึงข้อมูลวันว่างของห้อง
        fetch(`/calendar/check-availability?room_id=${roomId}&month=${currentMonth}&year=${currentYear}`)
            .then(response => {
                console.log('Response status:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Calendar data:', data);
                renderCalendar(data);
            })
            .catch(error => {
                console.error('Error loading calendar:', error);
                // แสดงข้อความ error ถ้าโหลดไม่ได้
                calendarContainer.innerHTML = `
                    <div class="p-3 text-center">
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            ไม่สามารถโหลดข้อมูลปฏิทินได้: ${error.message}
                        </div>
                        <button type="button" class="btn btn-primary btn-sm" onclick="loadCalendar()">
                            <i class="bi bi-arrow-clockwise me-1"></i>ลองใหม่
                        </button>
                    </div>
                `;
            });
    }
    
    // ฟังก์ชันสร้างตารางปฏิทิน
    function renderCalendar(data) {
        console.log('Rendering calendar with data:', data);
        
        // ชื่อเดือนภาษาไทย
        const monthNames = ['มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน', 
                           'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'];
        
        // อัปเดตชื่อเดือนและปีในหัวปฏิทิน
        document.getElementById('calendarTitle').textContent = `${monthNames[currentMonth - 1]} ${currentYear + 543}`;
        
        // สร้าง HTML สำหรับตารางปฏิทิน
        let html = `
            <table class="table table-bordered table-calendar mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center calendar-header-sun">อา.</th>
                        <th class="text-center calendar-header">จ.</th>
                        <th class="text-center calendar-header">อ.</th>
                        <th class="text-center calendar-header">พ.</th>
                        <th class="text-center calendar-header">พฤ.</th>
                        <th class="text-center calendar-header">ศ.</th>
                        <th class="text-center calendar-header-sat">ส.</th>
                    </tr>
                </thead>
                <tbody>
        `;
        
        // ดึงข้อมูลจาก API
        const firstDay = data.firstDay; // วันแรกของเดือน (1=จันทร์, 7=อาทิตย์)
        const daysInMonth = data.daysInMonth; // จำนวนวันในเดือน
        const today = new Date(); // วันที่ปัจจุบัน
        
        let dayCount = 1;
        
        // สร้างแถวของปฏิทิน (สูงสุด 6 แถว)
        for (let week = 0; week < 6; week++) {
            html += '<tr>';
            
            // สร้างคอลัมน์ (7 วัน)
            for (let day = 0; day < 7; day++) {
                if (week === 0 && day < firstDay - 1) {
                    // ช่องว่างก่อนวันที่ 1
                    html += '<td class="calendar-cell empty"></td>';
                } else if (dayCount > daysInMonth) {
                    // ช่องว่างหลังวันสุดท้ายของเดือน
                    html += '<td class="calendar-cell empty"></td>';
                } else {
                    // สร้างช่องวันที่
                    const dateStr = `${currentYear}-${String(currentMonth).padStart(2, '0')}-${String(dayCount).padStart(2, '0')}`;
                    const dayData = data.days[dayCount];
                    const isToday = today.getFullYear() === currentYear && 
                                  today.getMonth() + 1 === currentMonth && 
                                  today.getDate() === dayCount;
                    
                    // ตรวจสอบว่าห้องว่างหรือไม่
                    let isAvailable = true;
                    if (dayData && dayData.rooms && dayData.rooms[roomId]) {
                        isAvailable = dayData.rooms[roomId].available;
                        console.log(`Day ${dayCount} (${dateStr}) - Available: ${isAvailable}`);
                    } else {
                        console.log(`Day ${dayCount} (${dateStr}) - No data found`);
                    }
                    
                    // กำหนด CSS class ตามสถานะ
                    const cellClass = isAvailable ? 'available' : 'has-booking';
                    const todayClass = isToday ? 'today' : '';
                    const weekendClass = (day === 0 || day === 6) ? 'weekend' : '';
                    
                    // สร้าง HTML สำหรับช่องวันที่
                    html += `
                        <td class="calendar-cell ${cellClass} ${todayClass} ${weekendClass}" 
                            data-date="${dateStr}">
                            <div class="calendar-day-content">
                                <div class="calendar-day-number">${dayCount}</div>
                                ${!isAvailable ? '<div class="booking-status"><i class="bi bi-x-circle-fill"></i><small>จองแล้ว</small></div>' : ''}
                            </div>
                        </td>
                    `;
                    dayCount++;
                }
            }
            
            html += '</tr>';
            
            // หยุดถ้าครบวันที่ในเดือนแล้ว
            if (dayCount > daysInMonth) {
                break;
            }
        }
        
        html += `
                </tbody>
            </table>
        `;
        
        // แสดงตารางปฏิทิน
        calendarContainer.innerHTML = html;
        
        // เพิ่ม Event Listeners สำหรับปุ่มสลับเดือน
        // ลบ Event Listeners เก่าเพื่อป้องกันการทำงานซ้ำซ้อน
        const prevBtn = document.getElementById('prevMonthBtn');
        const nextBtn = document.getElementById('nextMonthBtn');
        
        // โคลนปุ่มเพื่อลบ Event Listeners เก่า
        const newPrevBtn = prevBtn.cloneNode(true);
        const newNextBtn = nextBtn.cloneNode(true);
        prevBtn.parentNode.replaceChild(newPrevBtn, prevBtn);
        nextBtn.parentNode.replaceChild(newNextBtn, nextBtn);
        
        // เพิ่ม Event Listeners ใหม่
        newPrevBtn.addEventListener('click', () => {
            currentMonth--;
            if (currentMonth < 1) {
                currentMonth = 12;
                currentYear--;
            }
            console.log('Previous month:', currentMonth, 'Year:', currentYear);
            loadCalendar();
        });
        
        newNextBtn.addEventListener('click', () => {
            currentMonth++;
            if (currentMonth > 12) {
                currentMonth = 1;
                currentYear++;
            }
            console.log('Next month:', currentMonth, 'Year:', currentYear);
            loadCalendar();
        });
        
        // เพิ่ม Event Listeners สำหรับวันที่ว่าง (คลิกเพื่อเลือกวัน)
        document.querySelectorAll('.calendar-cell.available').forEach(cell => {
            cell.addEventListener('click', function() {
                const date = this.dataset.date;
                // กรอกวันที่เช็คอิน
                checkInInput.value = date;
                
                // กำหนดวันเช็คเอาท์เป็นวันถัดไปโดยอัตโนมัติ
                const checkIn = new Date(date);
                const checkOut = new Date(checkIn);
                checkOut.setDate(checkOut.getDate() + 1);
                checkOutInput.value = checkOut.toISOString().split('T')[0];
                
                // คำนวณราคา
                calculatePrice();
                // ปิดปฏิทิน
                availabilityCalendar.style.display = 'none';
            });
        });
        
        // เพิ่ม Event Listeners สำหรับวันที่จองแล้ว (คลิกเพื่อแจ้งเตือน)
        document.querySelectorAll('.calendar-cell.has-booking').forEach(cell => {
            cell.addEventListener('click', function() {
                const date = this.dataset.date;
                alert(`วันที่ ${date} ห้องนี้จองแล้ว กรุณาเลือกวันอื่น`);
            });
        });
    }
    
    // Event Listeners สำหรับปุ่มเปิดปฏิทิน
    showCalendarBtn.addEventListener('click', () => {
        availabilityCalendar.style.display = 'block';
        // รีเซ็ตไปเดือนปัจจุบันเมื่อเปิดปฏิทิน
        currentMonth = new Date().getMonth() + 1;
        currentYear = new Date().getFullYear();
        loadCalendar();
    });
    
    showCalendarBtn2.addEventListener('click', () => {
        availabilityCalendar.style.display = 'block';
        // รีเซ็ตไปเดือนปัจจุบันเมื่อเปิดปฏิทิน
        currentMonth = new Date().getMonth() + 1;
        currentYear = new Date().getFullYear();
        loadCalendar();
    });
    
    // Event Listener สำหรับปุ่มปิดปฏิทิน
    closeCalendarBtn.addEventListener('click', () => {
        availabilityCalendar.style.display = 'none';
    });
    
    // Event Listeners สำหรับช่องวันที่ (แบบเดิม)
    checkInInput.addEventListener('change', function() {
        const checkIn = new Date(this.value);
        const minCheckOut = new Date(checkIn);
        minCheckOut.setDate(minCheckOut.getDate() + 1);
        
        // กำหนดวันที่เช็คเอาท์ขั้นต่ำ
        checkOutInput.min = minCheckOut.toISOString().split('T')[0];
        
        // ถ้าวันเช็คเอาท์เก่าไม่ถูกต้องให้เปลี่ยนเป็นวันถัดไป
        if (new Date(checkOutInput.value) <= checkIn) {
            checkOutInput.value = minCheckOut.toISOString().split('T')[0];
        }
        
        calculatePrice();
    });
    
    checkOutInput.addEventListener('change', calculatePrice);
    
    // กำหนดวันที่ขั้นต่ำ (วันนี้และพรุ่งนี้)
    const today = new Date();
    const tomorrow = new Date(today);
    tomorrow.setDate(tomorrow.getDate() + 1);
    
    checkInInput.min = today.toISOString().split('T')[0];
    checkOutInput.min = tomorrow.toISOString().split('T')[0];
});

// ฟังก์ชันจัดรูปแบบตัวเลข (ใส่คอมม่า)
function number_format(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}
</script>

<style>
/* Calendar Styles - Same as calendar/index.blade.php */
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

.calendar-cell.weekend {
    background-color: #f8f9fa;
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

.calendar-cell-preview.today {
    background-color: #e3f2fd;
    border: 2px solid #2196f3;
}

.calendar-navigation {
    background-color: #f8f9fa;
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
