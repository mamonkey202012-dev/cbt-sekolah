<?php

namespace App\Http\Controllers;

use App\Models\BankSoal;
use App\Models\Mapel;
use App\Models\OpsiJawaban;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
// BARIS USE BANKSOALCONTROLLER SUDAH DIHAPUS DARI SINI

class BankSoalController extends Controller
{
    /**
     * Tampilkan daftar bank soal.
     */
    public function index()
    {
        $soals = BankSoal::with(array('mapel', 'guru'))->latest()->paginate(10);
        return view('guru.bank-soal.index', compact('soals'));
    }

   /**
     * Tampilkan formulir tambah soal.
     */
    public function create()
    {
        // Daftar Mata Pelajaran SD beserta Kodenya agar database tidak error
        $mapelSD = [
            ['nama' => 'Pendidikan Pancasila', 'kode' => 'PPKN'],
            ['nama' => 'Bahasa Indonesia', 'kode' => 'BIND'],
            ['nama' => 'Matematika', 'kode' => 'MTK'],
            ['nama' => 'Ilmu Pengetahuan Alam dan Sosial (IPAS)', 'kode' => 'IPAS'],
            ['nama' => 'Pendidikan Agama dan Budi Pekerti', 'kode' => 'PABP'],
            ['nama' => 'Seni dan Budaya', 'kode' => 'SBDP'],
            ['nama' => 'Pendidikan Jasmani, Olahraga, dan Kesehatan (PJOK)', 'kode' => 'PJOK'],
            ['nama' => 'Bahasa Inggris', 'kode' => 'BING'],
            ['nama' => 'Muatan Lokal / Bahasa Daerah', 'kode' => 'MULOK']
        ];

        // Memasukkan otomatis ke database tanpa duplikasi menggunakan kondisi cek 'nama'
        foreach ($mapelSD as $mapel) {
            \App\Models\Mapel::firstOrCreate(
                ['nama' => $mapel['nama']], // Kondisi pengecekan agar tidak duplikat
                ['kode' => $mapel['kode']]  // Data tambahan yang ikut disimpan jika belum ada
            );
        }

        // Ambil semua data mapel yang sekarang sudah pasti terisi dengan kode lengkap
        $mapels = \App\Models\Mapel::all();
        
        return view('guru.bank-soal.create', compact('mapels'));
    }

    /**
     * Simpan soal baru beserta opsi jawabannya secara aman.
     */
    public function store(Request $request)
    {
        // 1. VALIDASI INPUT (Mencegah injeksi file berbahaya & RCE)
        $request->validate(array(
            'mapel_id' => array('required', 'exists:mapels,id'),
            'pertanyaan' => array('required', 'string'),
            'tipe' => array('required', 'in:pilihan_ganda,esai'),
            'gambar' => array('nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'),
            'audio' => array('nullable', 'mimes:mp3,wav', 'max:10240'), // Batas 10MB
            'video' => array('nullable', 'mimes:mp4,webm', 'max:20480'), // Batas 20MB
            'tingkat_kesulitan' => array('required', 'in:mudah,sedang,sulit'),
            // Validasi opsi jika tipe pilihan ganda dipilih
            'opsi' => array('required_if:tipe,pilihan_ganda', 'array'),
            'opsi.0' => array('required_if:tipe,pilihan_ganda', 'string'),
            'opsi.1' => array('required_if:tipe,pilihan_ganda', 'string'),
            'opsi.2' => array('required_if:tipe,pilihan_ganda', 'string'),
            'opsi.3' => array('required_if:tipe,pilihan_ganda', 'string'),
            'opsi.4' => array('required_if:tipe,pilihan_ganda', 'string'),
            'jawaban_benar' => array('required_if:tipe,pilihan_ganda', 'integer', 'between:0,4'),
        ));

        // 2. TRANSAKSI DATABASE (Menjaga keutuhan data)
        DB::transaction(function () use ($request) {
            $gambarPath = null;
            $audioPath = null;
            $videoPath = null;

            // Proses penyimpanan file media ke disk publik
            if ($request->hasFile('gambar')) {
                $gambarPath = $request->file('gambar')->store('media/gambar', 'public');
            }
            if ($request->hasFile('audio')) {
                $audioPath = $request->file('audio')->store('media/audio', 'public');
            }
            if ($request->hasFile('video')) {
                $videoPath = $request->file('video')->store('media/video', 'public');
            }

            // Simpan data soal utama
            $soal = BankSoal::create(array(
                'mapel_id' => $request->mapel_id,
                'guru_id' => auth()->id(),
                'pertanyaan' => $request->pertanyaan,
                'tipe' => $request->tipe,
                'gambar' => $gambarPath,
                'audio' => $audioPath,
                'video' => $videoPath,
                'tingkat_kesulitan' => $request->tingkat_kesulitan,
            ));

            // Jika tipe pilihan ganda, simpan kelima opsi jawaban
            if ($request->tipe === 'pilihan_ganda') {
                $opsiInputs = $request->input('opsi');
                $jawabanBenarIndex = (int) $request->input('jawaban_benar');

                foreach ($opsiInputs as $index => $teksOpsi) {
                    OpsiJawaban::create(array(
                        'bank_soal_id' => $soal->id,
                        'teks' => $teksOpsi,
                        'is_benar' => ($index === $jawabanBenarIndex),
                    ));
                }
            }
        });

        return redirect()->route('guru.bank-soal.index')->with('success', 'Soal baru berhasil diterbitkan ke dalam Bank Soal.');
    }
}