<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\BankSoalKuis;
use App\Models\HasilKuis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Symfony\Component\HttpKernel\Exception\HttpException;

class GuruController extends Controller
{
    private function pastikanGuru(): void
    {
        $user = Auth::user();

        if ($user === null || $user->role !== 'guru') {
            throw new HttpException(403, 'Anda tidak memiliki akses sebagai guru.');
        }
    }

    public function index()
    {
        $this->pastikanGuru();

        $jumlahSiswa = User::where('role', 'siswa')->count();

        $jumlahSoal = BankSoalKuis::count();

        $jumlahHasil = HasilKuis::count();

        $rataRataNilai = HasilKuis::avg('nilai') ?? 0;

        $siswa = User::where('role', 'siswa')
            ->latest()
            ->paginate(10, ['*'], 'siswa_page');

        $daftarSoal = BankSoalKuis::orderBy('bab')
            ->orderBy('nomor_soal')
            ->get();

        $hasilBelajar = HasilKuis::with('user')
            ->latest('waktu_selesai')
            ->paginate(10, ['*'], 'hasil_page');

        return view('dashboard.guru', compact(
            'jumlahSiswa',
            'jumlahSoal',
            'jumlahHasil',
            'rataRataNilai',
            'siswa',
            'daftarSoal',
            'hasilBelajar'
        ));
    }

    public function tambahSiswa(Request $request)
    {
        $this->pastikanGuru();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.required' => 'Nama siswa wajib diisi.',
            'email.required' => 'Email siswa wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'siswa',
        ]);

        return redirect()->route('guru.dashboard')
            ->with('success', 'Akun siswa berhasil didaftarkan.');
    }

    public function perbaruiSoal(Request $request, $id)
    {
        $this->pastikanGuru();

        $soal = BankSoalKuis::findOrFail($id);

        $data = $request->validate([
            'pertanyaan' => ['required', 'string'],
            'pilihan' => ['required', 'array', 'size:4'],
            'pilihan.0' => ['required', 'string', 'max:1000'],
            'pilihan.1' => ['required', 'string', 'max:1000'],
            'pilihan.2' => ['required', 'string', 'max:1000'],
            'pilihan.3' => ['required', 'string', 'max:1000'],
            'jawaban_benar' => ['required', 'integer', 'between:0,3'],
            'pembahasan' => ['nullable', 'string'],
        ], [
            'pertanyaan.required' => 'Pertanyaan wajib diisi.',
            'pilihan.required' => 'Semua pilihan jawaban wajib diisi.',
            'pilihan.size' => 'Soal harus memiliki empat pilihan jawaban.',
            'jawaban_benar.required' => 'Kunci jawaban wajib dipilih.',
            'jawaban_benar.between' => 'Kunci jawaban harus A, B, C, atau D.',
        ]);

        $soal->update([
            'pertanyaan' => $data['pertanyaan'],
            'pilihan' => $data['pilihan'],
            'jawaban_benar' => $data['jawaban_benar'],
            'pembahasan' => $data['pembahasan'] ?? null,
        ]);

        return redirect()->route('guru.dashboard')
            ->with('success', 'Soal kuis berhasil diperbarui.');
    }

    public function hapusSoal($id)
    {
        $this->pastikanGuru();

        $soal = BankSoalKuis::findOrFail($id);

        $soal->delete();

        return redirect()->route('guru.dashboard')
            ->with('success', 'Soal kuis berhasil dihapus.');
    }

    public function eksporNilai()
    {
        $this->pastikanGuru();

        $hasil = HasilKuis::with('user')
            ->orderBy('waktu_selesai')
            ->get();

        $namaFile = 'nilai-siswa-agroloka-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($hasil) {
            $output = fopen('php://output', 'w');

            fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($output, [
                'No',
                'Nama Siswa',
                'Email',
                'Bab',
                'Jumlah Benar',
                'Jumlah Soal',
                'Nilai',
                'Waktu Selesai',
            ], ';');

            foreach ($hasil as $index => $item) {
                fputcsv($output, [
                    $index + 1,
                    $item->user->name ?? '-',
                    $item->user->email ?? '-',
                    'Bab ' . $item->bab,
                    $item->jumlah_benar,
                    $item->jumlah_soal,
                    $item->nilai,
                    $item->waktu_selesai
                        ? $item->waktu_selesai->format('d-m-Y H:i')
                        : '-',
                ], ';');
            }

            fclose($output);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
