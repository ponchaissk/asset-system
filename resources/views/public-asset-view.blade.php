<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อมูลครุภัณฑ์: {{ $asset->code }}</title>
    {{-- ใช้ Tailwind CSS ผ่าน CDN เพื่อความสวยงามโดยไม่ต้องลง Node.js --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Sarabun', sans-serif; background-color: #f3f4f6; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">

    <div class="w-full max-w-md bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
        
        {{-- ส่วนหัว / รูปภาพ --}}
        <div class="bg-blue-600 p-4 text-center">
            <h1 class="text-white text-lg font-bold">ข้อมูลทะเบียนทรัพย์สิน</h1>
            <p class="text-blue-100 text-sm">โรงเรียนสตรีสิริเกศ</p>
        </div>

        {{-- แสดงรูปภาพ (ถ้ามี) --}}
        @if($asset->image_path)
            <div class="h-64 w-full bg-gray-100 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('storage/' . $asset->image_path) }}" alt="Asset Image" class="object-cover h-full w-full">
            </div>
        @else
            <div class="h-32 w-full bg-gray-100 flex items-center justify-center text-gray-400">
                <span class="text-sm">ไม่มีรูปภาพ</span>
            </div>
        @endif

        {{-- ข้อมูลรายละเอียด --}}
        <div class="p-6 space-y-4">
            
            <div class="text-center mb-6">
                <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">
                    {{ $asset->status === 'active' ? 'ปกติ' : 'ชำรุด/จำหน่าย' }}
                </span>
                <h2 class="text-xl font-bold text-gray-800 mt-2">{{ $asset->name }}</h2>
                <p class="text-gray-500 text-sm">{{ $asset->code }}</p>
            </div>

            <div class="border-t border-gray-100 pt-4">
                <dl class="divide-y divide-gray-100">
                    <div class="px-4 py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">หมวดหมู่</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $asset->type->name ?? '-' }}</dd>
                    </div>
                    <div class="px-4 py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">สถานที่ตั้ง</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $asset->location->name ?? '-' }}</dd>
                    </div>
                    <div class="px-4 py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">ผู้รับผิดชอบ</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $asset->personnel->name ?? '-' }}</dd>
                    </div>
                    <div class="px-4 py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">วันที่ได้รับ</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            {{ $asset->acquired_at ? \Carbon\Carbon::parse($asset->acquired_at)->addYears(543)->format('d/m/Y') : '-' }}
                        </dd>
                    </div>
                     <div class="px-4 py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">อายุการใช้งาน</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $asset->age_text ?? '-' }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Footer --}}
        <div class="bg-gray-50 px-6 py-4 text-center">
            <p class="text-xs text-gray-500">ระบบบริหารจัดการพัสดุครุภัณฑ์</p>
        </div>
    </div>

</body>
</html>