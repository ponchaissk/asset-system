<div class="flex flex-col items-center justify-center p-4 border rounded-lg bg-white">
    @php
        $record = $getRecord();
    @endphp

    @if($record)
        {{-- QR Code --}}
        <div class="mb-2">
            {!! SimpleSoftwareIO\QrCode\Facades\QrCode::size(150)->generate(route('asset.public_view', $record->id)) !!}
        </div>
        
        {{-- รหัสครุภัณฑ์ --}}
        <div class="text-sm font-bold text-gray-600">{{ $record->code }}</div>
        
        {{-- ปุ่ม Print --}}
        <a href="{{ route('asset.print-qr', $record) }}" target="_blank" 
           class="mt-3 px-4 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700 transition inline-flex items-center gap-2">
           🖨️ พิมพ์สติ๊กเกอร์
        </a>
    @else
        <p class="text-gray-500">บันทึกข้อมูลก่อน เพื่อแสดง QR Code</p>
    @endif
</div>