<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;

class PublicAssetController extends Controller
{
    public function show($id)
    {
        // ค้นหาครุภัณฑ์ตาม ID
        $asset = Asset::findOrFail($id);

        // ส่งข้อมูลไปยังหน้า View (ที่เราจะสร้างในขั้นตอนต่อไป)
        return view('public-asset-view', compact('asset'));
    }
}