<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>QR Code: {{ $record->code }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Sarabun:wght@400;700&display=swap');
        
        body {
            font-family: 'Sarabun', sans-serif;
            margin: 0;
            padding: 0;
        }

        /* ตั้งค่าขนาดกระดาษสำหรับสติ๊กเกอร์ */
        @page {
            size: 5cm 3cm;
            margin: 0;
        }

        .sticker {
            width: 5cm;
            height: 3cm;
            border: 1px solid #ddd; /* เส้นขอบตอนดูหน้าจอ (จะไม่เห็นตอนปริ้น) */
            box-sizing: border-box;
            padding: 5px;
            display: flex;
            flex-direction: row;
            align-items: center;
            overflow: hidden;
        }

        .qr-area {
            width: 35%;
            text-align: center;
        }

        .info-area {
            width: 65%;
            padding-left: 5px;
            font-size: 10px;
            line-height: 1.2;
        }

        .school-name {
            font-weight: bold;
            font-size: 10px;
            margin-bottom: 2px;
        }

        .asset-code {
            font-weight: bold;
            font-size: 12px;
            margin-bottom: 2px;
        }

        .asset-name {
            font-size: 9px;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
            max-width: 100%;
        }

        /* ซ่อนเส้นขอบเมื่อสั่งปริ้น */
        @media print {
            .sticker { border: none; }
        }
    </style>
</head>
<body>
    <div class="sticker">
        <div class="qr-area">
            {{-- สร้าง QR Code ที่ลิงก์กลับไปหน้า Admin View --}}
            {!! QrCode::size(50)->generate(route('asset.public_view', $record->id)) !!}
        </div>
        <div class="info-area">
            <div class="school-name">โรงเรียนสตรีสิริเกศ</div>
            <div>รหัสทรัพย์สิน:</div>
            <div class="asset-code">{{ $record->code }}</div>
            <div class="asset-name">{{ $record->name }}</div>
            <div class="asset-name">{{ $record->location->name ?? '-' }}</div>
        </div>
    </div>
    
    <script>
        // สั่งปริ้นอัตโนมัติเมื่อเปิดหน้า
        window.onload = function() { window.print(); }
    </script>
</body>
</html>