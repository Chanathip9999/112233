@extends('layouts.app')

@section('title', 'เลือกประเภทห้องพัก')

@section('content')
<div class="hero-section">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-4">ยินดีต้อนรับสู่ออมรีสอด</h1>
        <p class="lead mb-4">เลือกประเภทห้องที่ต้องการจองได้เลย</p>
    </div>
</div>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card room-card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-wind display-1 text-primary mb-3"></i>
                    <h5 class="card-title">แอร์เตียงเดี่ยว</h5>
                    <p class="card-text">ห้องพักปรับอากาศ พร้อมเตียงขนาดเดี่ยว</p>
                    <p class="text-primary fw-bold">500 บาท/คืน</p>
                    <a href="{{ route('rooms.type', 'air_single') }}" class="btn btn-primary-custom w-100">
                        เลือกห้องนี้
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card room-card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-wind display-1 text-info mb-3"></i>
                    <h5 class="card-title">แอร์เตียงคู่</h5>
                    <p class="card-text">ห้องพักปรับอากาศ พร้อมเตียงขนาดคู่</p>
                    <p class="text-info fw-bold">900 บาท/คืน</p>
                    <a href="{{ route('rooms.type', 'air_double') }}" class="btn btn-primary-custom w-100">
                        เลือกห้องนี้
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card room-card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-fan display-1 text-success mb-3"></i>
                    <h5 class="card-title">พัดลมเตียงเดี่ยว</h5>
                    <p class="card-text">ห้องพักพัดลม พร้อมเตียงขนาดเดี่ยว</p>
                    <p class="text-success fw-bold">400 บาท/คืน</p>
                    <a href="{{ route('rooms.type', 'fan_single') }}" class="btn btn-primary-custom w-100">
                        เลือกห้องนี้
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card room-card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-fan display-1 text-warning mb-3"></i>
                    <h5 class="card-title">พัดลมเตียงคู่</h5>
                    <p class="card-text">ห้องพักพัดลม พร้อมเตียงขนาดคู่</p>
                    <p class="text-warning fw-bold">800 บาท/คืน</p>
                    <a href="{{ route('rooms.type', 'fan_double') }}" class="btn btn-primary-custom w-100">
                        เลือกห้องนี้
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
