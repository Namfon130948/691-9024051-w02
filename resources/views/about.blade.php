@extends('layouts.master')

@section('title', 'ประวัติการศึกษา')

@section('content')
<div class="space-y-6">
    <div class="border-b pb-4">
        <h1 class="text-3xl font-bold text-gray-800">🎓 ประวัติการศึกษา (Education History)</h1>
        <p class="text-gray-500 mt-1">ข้อมูลรายละเอียดเส้นทางการศึกษาตั้งแต่อดีตจนถึงปัจจุบัน</p>
    </div>

    <!-- เส้นไทม์ไลน์ประวัติการศึกษา -->
    <div class="relative border-l border-gray-200 ml-4 space-y-6">
        <!-- ระดับอุดมศึกษา -->
        <div class="mb-6 ml-6">
            <span class="absolute flex items-center justify-center w-6 h-6 bg-blue-100 rounded-full -left-3 ring-8 ring-white">
                <span class="w-3 h-3 bg-blue-600 rounded-full"></span>
            </span>
            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                <span class="text-xs font-semibold text-blue-600 uppercase bg-blue-50 px-2 py-1 rounded">พ.ศ. 2567 - ปัจจุบัน</span>
                <h3 class="text-lg font-bold text-gray-800 mt-2">ระดับปริญญาตรี</h3>
                <p class="text-sm font-medium text-gray-600">สาขาวิชาเทคโนโลยีสารสนเทศ คณะวิทยาศาสตร์และเทคโนโลยี</p>
                <p class="text-xs text-gray-500 mt-1">เน้นศึกษาการพัฒนาซอฟต์แวร์, ระบบฐานข้อมูล, และการพัฒนาเว็บแอปพลิเคชันด้วยเทคโนโลยีสมัยใหม่</p>
            </div>
        </div>

        <!-- ระดับมัธยมปลาย -->
        <div class="mb-6 ml-6">
            <span class="absolute flex items-center justify-center w-6 h-6 bg-gray-100 rounded-full -left-3 ring-8 ring-white">
                <span class="w-3 h-3 bg-gray-400 rounded-full"></span>
            </span>
            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                <span class="text-xs font-semibold text-gray-500 uppercase bg-gray-100 px-2 py-1 rounded">พ.ศ. 2564 - 2566</span>
                <h3 class="text-lg font-bold text-gray-800 mt-2">ระดับมัธยมศึกษาตอนปลาย</h3>
                <p class="text-sm font-medium text-gray-600">วิทยาลัยนาฏศิลปจันทบุรี</p>
                <p class="text-xs text-gray-500 mt-1">แผนการเรียน วิทยาศาสตร์ - คณิตศาสตร์ (หรือตามจริงของคุณ)</p>
            </div>
        </div>

        <!-- ระดับมัธยมต้น -->
        <div class="ml-6">
            <span class="absolute flex items-center justify-center w-6 h-6 bg-gray-100 rounded-full -left-3 ring-8 ring-white">
                <span class="w-3 h-3 bg-gray-400 rounded-full"></span>
            </span>
            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                <span class="text-xs font-semibold text-gray-500 uppercase bg-gray-100 px-2 py-1 rounded">พ.ศ. 2561 - 2563</span>
                <h3 class="text-lg font-bold text-gray-800 mt-2">ระดับมัธยมศึกษาตอนต้น</h3>
                <p class="text-sm font-medium text-gray-600">วิทยาลัยนาฏศิลปจันทบุรี</p>
                <p class="text-xs text-gray-500 mt-1">การศึกษาภาคบังคับขั้นพื้นฐาน</p>
            </div>
        </div>
    </div>

    <!-- เป้าหมายในการศึกษา -->
    <div class="mt-8 bg-blue-50 p-4 rounded-lg border border-blue-100 text-sm">
        <h4 class="font-bold text-blue-800 mb-1">🎯 ความคาดหวังในวิชานี้:</h4>
        <p class="text-blue-700 leading-relaxed">ต้องการเข้าใจโครงสร้างของเฟรมเวิร์ก Laravel อย่างถ่องแท้ เพื่อสามารถนำไปประยุกต์ใช้ในการเขียนเว็บแอปพลิเคชันที่มีระบบฐานข้อมูลซับซ้อนในโปรเจกต์จบการศึกษาได้</p>
    </div>
</div>
@endsection