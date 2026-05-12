<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function testUpload(Request $request)
    {
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            echo "File diterima: " . $file->getClientOriginalName();
            echo "<br>Ukuran: " . $file->getSize();
            echo "<br>Mime: " . $file->getMimeType();

            $path = $file->storeAs('foto-barang', 'test_' . time() . '.jpg', 'public');
            echo "<br>Tersimpan di: " . $path;
            return;
        }
        echo "Tidak ada file";
    }

    public function form()
    {
        return view('test-upload');
    }
}
