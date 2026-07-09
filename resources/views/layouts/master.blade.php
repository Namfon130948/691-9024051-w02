<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'ระบบจัดการข้อมูล') - Week 2 Assignment</title>
    <!-- นำเข้า Tailwind CSS เพื่อความสวยงาม -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex flex-col min-screen justify-between min-h-screen">

    <!-- ส่วนหัวของเว็บไซต์ (Header / Navigation) -->
    <nav class="bg-blue-600 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center">
                    <span class="font-bold text-xl tracking-wider">MY_PROJECT</span>
                    <div class="hidden md:block ml-10 flex items-baseline space-x-4">
                        <a href="{{ url('/') }}" class="hover:bg-blue-700 px-3 py-2 rounded-md text-sm font-medium">หน้าแรก</a>
                        <a href="{{ url('/about') }}" class="hover:bg-blue-700 px-3 py-2 rounded-md text-sm font-medium">เกี่ยวกับเรา</a>
                        <a href="{{ url('/services') }}" class="hover:bg-blue-700 px-3 py-2 rounded-md text-sm font-medium">บริการของเรา</a>
                    </div>
                </div>
                <div class="text-sm bg-blue-700 px-3 py-2 rounded-md">
                    สัปดาห์ที่ 2: Blade Template
                </div>
            </div>
        </div>
    </nav>

    <!-- ส่วนเนื้อหาหลักที่แต่ละหน้าจะมาแสดงผล (Main Content) -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            @yield('content')
        </div>
    </main>

    <!-- ส่วนท้ายของเว็บไซต์ (Footer) -->
    <footer class="bg-gray-800 text-gray-300 text-center py-4 border-t border-gray-700">
        <div class="max-w-7xl mx-auto px-4">
            <p class="text-sm">© 2026 ระบบพัฒนาด้วย Laravel Blade Template - งานสัปดาห์ที่ 2</p>
            <p class="text-xs text-gray-500 mt-1">จัดทำโดยนักศึกษา | คณะวิทยาศาสตร์และเทคโนโลยี</p>
        </div>
    </footer>

</body>
</html>