<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Materi;

class MateriController extends Controller
{
    // Fungsi untuk Dosen mengunggah materi
    public function upload(Request $request)
    {
        $request->validate([
            'kode_mk'     => 'required',
            'semester'    => 'required|integer',
            'file_materi' => 'required|mimes:pdf,pptx,docx|max:10240', // Maks 10MB
        ]);

        // Simpan file ke folder storage/app/public/materi
        $path = $request->file('file_materi')->store('materi', 'public');

        $materi = Materi::create([
            'username_dosen' => $request->user()->username_dosen, // Diambil dari token login Dosen
            'kode_mk'        => $request->kode_mk,
            'semester'       => $request->semester,
            'file_materi'    => $path,
            'tanggal_upload' => now(),
        ]);

        return response()->json([
            'message' => 'Materi berhasil diunggah',
            'data'    => $materi
        ], 201);
    }

    // Fungsi untuk Mahasiswa melihat materi per semester
    public function getMateriBySemester($semester)
    {
        // Mengambil data materi beserta relasi dosen pengajarnya
        $materi = Materi::where('semester', $semester)->get();

        return response()->json([
            'message' => 'Berhasil mengambil data materi',
            'data'    => $materi
        ]);
    }
}