<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CompilerController extends Controller
{
    /**
     * Menampilkan halaman utama Python Compiler.
     * Karena menggunakan Pyodide, eksekusi Python terjadi di browser,
     * jadi kita hanya perlu me-return view di sini.
     */
    public function index()
    {
        return view('compiler.index');
    }

    /**
     * (OPSIONAL) Method untuk menyimpan file dataset ke server
     * Gunakan ini HANYA jika Anda ingin file siswa tersimpan permanen di folder public/uploads.
     * Jika hanya untuk analisis sesaat di browser, method ini tidak wajib dipakai.
     */
    public function storeFile(Request $request)
    {
        // 1. Validasi File
        $request->validate([
            'dataset' => 'required|file|mimes:csv,xlsx,xls|max:5120', // Maks 5MB
        ]);

        // 2. Proses Upload
        if ($request->hasFile('dataset')) {
            $file = $request->file('dataset');
            $fileName = time() . '_' . $file->getClientOriginalName();
            
            // Simpan ke folder public/uploads/datasets
            $file->move(public_path('uploads/datasets'), $fileName);

            return response()->json([
                'success' => true,
                'message' => 'File berhasil diupload ke server!',
                'file_url' => asset('uploads/datasets/' . $fileName),
                'file_name' => $fileName
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Gagal upload file.'], 400);
    }
}