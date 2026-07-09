@extends('layouts.master')

@section('title', 'ข้อมูลประวัตินักศึกษา')

@section('content')
<div class="space-y-6">
    <!-- ส่วนหัวโปรไฟล์ -->
    <div class="bg-gradient-to-r flex flex-col md:flex-row items-center justify-between from-blue-500 to-indigo-600 p-6 rounded-xl text-white shadow-sm">
        <div class="space-y-2 text-center md:text-left mb-4 md:mb-0">
            <span class="bg-blue-700 text-xs px-3 py-1 rounded-full font-semibold uppercase tracking-wider">Student Profile</span>
            <h1 class="text-3xl font-bold mt-1">แฟ้มสะสมผลงานนักศึกษา</h1>
            <p class="text-blue-100">ระบบแสดงข้อมูลประวัติและผลการศึกษาในรายวิชาการพัฒนาเว็บแอปพลิเคชัน</p>
        </div>
        <div class="bg-white/10 px-4 py-3 rounded-lg border border-white/20 text-center">
            <p class="text-xs uppercase tracking-wider text-blue-200">รหัสนักศึกษา</p>
            <p class="text-xl font-mono font-bold tracking-tight">6714421003</p>
        </div>
    </div>

    <!-- รายละเอียดข้อมูลส่วนตัว -->
    <div class="mt-8">
        <h2 class="text-xl font-bold text-gray-800 border-b pb-2 mb-4">📝 ข้อมูลส่วนตัวพื้นฐาน (General Information)</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div class="p-3 bg-gray-50 rounded border flex justify-between">
                <span class="font-semibold text-gray-500">ชื่อ-นามสกุล:</span>
                <span class="text-gray-800 font-medium">น้ำฝน วรรณภักดี</span>
            </div>
            <div class="p-3 bg-gray-50 rounded border flex justify-between">
                <span class="font-semibold text-gray-500">ระดับการศึกษา:</span>
                <span class="text-gray-800 font-medium">ปริญญาตรี (ภาคปกติ)</span>
            </div>
            <div class="p-3 bg-gray-50 rounded border flex justify-between">
                <span class="font-semibold text-gray-500">สาขาวิชา:</span>
                <span class="text-gray-800 font-medium">เทคโนโลยีสารสนเทศ</span>
            </div>
            <div class="p-3 bg-gray-50 rounded border flex justify-between">
                <span class="font-semibold text-gray-500">คณะ:</span>
                <span class="text-gray-800 font-medium">วิทยาการคอมพิวเตอร์และเทคโนโลยีสารสนเทศ</span>
            </div>
            <div class="p-3 bg-gray-50 rounded border flex justify-between">
                <span class="font-semibold text-gray-500">อีเมลติดต่อ:</span>
                <span class="text-gray-800 font-medium">6714421003@rbru.ac.th</span>
            </div>
            <div class="p-3 bg-gray-50 rounded border flex justify-between">
                <span class="font-semibold text-gray-500">สถานะนักศึกษา:</span>
                <span class="text-green-600 font-medium bg-green-50 px-2 py-0.5 rounded border border-green-200">กำลังศึกษา</span>
            </div>
        </div>
    </div>

    <!-- ทักษะความสามารถ -->
    <div class="mt-6">
        <h2 class="text-xl font-bold text-gray-800 border-b pb-2 mb-4">⚡ ทักษะความสามารถทางคอมพิวเตอร์</h2>
        <div class="space-y-3 text-sm">
            <div>
                <div class="flex justify-between mb-1">
                    <span class="font-medium text-gray-700">HTML5 / CSS3 / Tailwind CSS</span>
                    <span class="text-gray-500">80%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-blue-600 h-2 rounded-full" style="width: 80%"></div>
                </div>
            </div>
            <div>
                <div class="flex justify-between mb-1">
                    <span class="font-medium text-gray-700">PHP / Laravel Framework</span>
                    <span class="text-gray-500">65%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-amber-500 h-2 rounded-full" style="width: 65%"></div>
                </div>
            </div>
            <div>
                <div class="flex justify-between mb-1">
                    <span class="font-medium text-gray-700">จัดการฐานข้อมูล (MySQL / XAMPP)</span>
                    <span class="text-gray-500">70%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-emerald-500 h-2 rounded-full" style="width: 70%"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection