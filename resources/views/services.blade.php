@extends('layouts.master')

@section('title', 'วิชาที่กำลังศึกษา')

@section('content')
<div class="space-y-6">
    <div class="border-b pb-4">
        <h1 class="text-3xl font-bold text-gray-800">📚 รายวิชาที่ลงทะเบียนเรียนในเทอมนี้</h1>
        <p class="text-gray-500 mt-1">รายการวิชาหลักในแผนการเรียนเพื่อพัฒนาทักษะด้านเทคโนโลยีสารสนเทศ</p>
    </div>

    <!-- แสดงรายการรายวิชาเป็นแบบตารางและรายละเอียด -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
        <!-- วิชาที่ 1 -->
        <div class="p-5 border rounded-xl bg-white shadow-sm hover:border-blue-400 transition flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-mono font-bold bg-blue-100 text-blue-700 px-2 py-1 rounded">SWE-204</span>
                    <span class="text-xs text-gray-400">3 หน่วยกิต</span>
                </div>
                <h3 class="text-base font-bold text-gray-800 mb-2">Web Application Development</h3>
                <p class="text-gray-600 text-xs leading-relaxed">ศึกษาโครงสร้างสถาปัตยกรรมแบบ MVC การใช้งานเทมเพลตเอนจิน (Blade) การจัดการเราเตอร์ (Routing) และการเชื่อมต่อฐานข้อมูลผ่านมาตรฐาน Eloquent ORM ของ Laravel</p>
            </div>
            <div class="mt-4 pt-2 border-t text-xs text-gray-500">สถานะวิชา: กำลังเรียน (เรียนสัปดาห์ที่ 2)</div>
        </div>

        <!-- วิชาที่ 2 -->
        <div class="p-5 border rounded-xl bg-white shadow-sm hover:border-green-400 transition flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-mono font-bold bg-green-100 text-green-700 px-2 py-1 rounded">DAT-201</span>
                    <span class="text-xs text-gray-400">3 หน่วยกิต</span>
                </div>
                <h3 class="text-base font-bold text-gray-800 mb-2">Database Management Systems</h3>
                <p class="text-gray-600 text-xs leading-relaxed">การออกแบบฐานข้อมูลเชิงสัมพันธ์ (Relational Database) การเขียนคำสั่ง SQL เพื่อคิวรีข้อมูล การทำ Normalization และการบริหารจัดการสิทธิ์ผู้ใช้งานระบบฐานข้อมูล</p>
            </div>
            <div class="mt-4 pt-2 border-t text-xs text-gray-500">สถานะวิชา: กำลังเรียน</div>
        </div>

        <!-- วิชาที่ 3 -->
        <div class="p-5 border rounded-xl bg-white shadow-sm hover:border-purple-400 transition flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-mono font-bold bg-purple-100 text-purple-700 px-2 py-1 rounded">NET-302</span>
                    <span class="text-xs text-gray-400">3 หน่วยกิต</span>
                </div>
                <h3 class="text-base font-bold text-gray-800 mb-2">Computer Network & Security</h3>
                <p class="text-gray-600 text-xs leading-relaxed">โครงสร้างสถาปัตยกรรมเครือข่ายคอมพิวเตอร์ แบบจำลอง OSI Model การทำงานของโปรโตคอล TCP/IP การจัดสรร Subnet IP และพื้นฐานความปลอดภัยบนระบบเครือข่าย</p>
            </div>
            <div class="mt-4 pt-2 border-t text-xs text-gray-500">暗สถานะวิชา: กำลังเรียน</div>
        </div>

        <!-- วิชาที่ 4 -->
        <div class="p-5 border rounded-xl bg-white shadow-sm hover:border-amber-400 transition flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-mono font-bold bg-amber-100 text-amber-700 px-2 py-1 rounded">GEN-101</span>
                    <span class="text-xs text-gray-400">2 หน่วยกิต</span>
                </div>
                <h3 class="text-base font-bold text-gray-800 mb-2">English for Technology</h3>
                <p class="text-gray-600 text-xs leading-relaxed">การพัฒนาทักษะการฟัง พูด อ่าน และเขียนภาษาอังกฤษ สำหรับสายงานเทคโนโลยีสารสนเทศ การอ่านคู่มือทางเทคนิค (Documentation) และการนำเสนองานเชิงวิชาการ</p>
            </div>
            <div class="mt-4 pt-2 border-t text-xs text-gray-500">สถานะวิชา: กำลังเรียน</div>
        </div>
    </div>
</div>
@endsection