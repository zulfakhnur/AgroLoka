<?php

namespace App\Http\Controllers;

use App\Models\BankSoalKuis;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Halaman guru untuk mengelola soal latihan (tabel bank_soal_kuis).
 * Akses dijaga middleware "guru" di routes/web.php.
 */
class GuruSoalController extends Controller
{
    /** Daftar soal satu bab (tab bab di atas). */
    public function index(Request $request)
    {
        $bab = $this->bab($request->query('bab', '01'));

        return view('guru.soal.index', [
            'bab'     => $bab,
            'babAll'  => config('agroloka_soal'),
            'jumlah'  => BankSoalKuis::selectRaw('bab, count(*) as jml')->groupBy('bab')->pluck('jml', 'bab'),
            'daftar'  => BankSoalKuis::where('bab', $bab)->orderBy('nomor_soal')->get(),
        ]);
    }

    public function create(Request $request)
    {
        $bab = $this->bab($request->query('bab', '01'));

        return view('guru.soal.form', [
            'soal' => new BankSoalKuis(['bab' => $bab]),
            'judulBab' => config("agroloka_soal.$bab.judul"),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        // nomor baru = nomor terbesar + 1 (nomor tidak dirapatkan lagi saat ada yang dihapus)
        $data['nomor_soal'] = (BankSoalKuis::where('bab', $data['bab'])->max('nomor_soal') ?? 0) + 1;

        BankSoalKuis::create($data);

        return redirect()->route('guru.soal.index', ['bab' => $data['bab']])
            ->with('sukses', 'Soal berhasil ditambahkan.');
    }

    public function edit(BankSoalKuis $soal)
    {
        return view('guru.soal.form', [
            'soal' => $soal,
            'judulBab' => config("agroloka_soal.{$soal->bab}.judul"),
        ]);
    }

    public function update(Request $request, BankSoalKuis $soal)
    {
        $data = $this->validasi($request);
        unset($data['bab']);   // bab dan nomor soal tidak berubah saat mengedit

        $soal->update($data);

        return redirect()->route('guru.soal.index', ['bab' => $soal->bab])
            ->with('sukses', 'Soal berhasil diperbarui.');
    }

    public function destroy(BankSoalKuis $soal)
    {
        // SesiLatihan membagi dengan jumlah soal, jadi satu bab tidak boleh kosong
        if (BankSoalKuis::where('bab', $soal->bab)->count() <= 1) {
            return back()->with('galat', 'Tiap bab minimal harus punya 1 soal, soal terakhir tidak bisa dihapus.');
        }

        $soal->delete();

        return back()->with('sukses', 'Soal berhasil dihapus.');
    }

    /* ---------- Alat bantu ---------- */

    /** Memastikan kode bab valid (01-05), selain itu 404. */
    private function bab(string $bab): string
    {
        abort_unless(config("agroloka_soal.$bab"), 404);

        return $bab;
    }

    /** Memeriksa isian form lalu mengubahnya ke bentuk kolom database. */
    private function validasi(Request $request): array
    {
        $v = $request->validate([
            'bab'           => ['required', Rule::in(array_keys(config('agroloka_soal')))],
            'jenis'         => ['required', 'in:pilihan_ganda,essay'],
            'pertanyaan'    => ['required', 'string', 'max:1000'],
            'pembahasan'    => ['nullable', 'string', 'max:2000'],
            'pilihan'       => ['required_if:jenis,pilihan_ganda', 'nullable', 'array', 'size:4'],
            'pilihan.*'     => ['required_if:jenis,pilihan_ganda', 'nullable', 'string', 'max:300'],
            'jawaban_benar' => ['required_if:jenis,pilihan_ganda', 'nullable', 'integer', 'between:0,3'],
            'jawaban_essay' => ['required_if:jenis,essay', 'nullable', 'string', 'max:200'],
            'kata_kunci'    => ['required_if:jenis,essay', 'nullable', 'string', 'max:300'],
        ], [
            'pertanyaan.required'          => 'Pertanyaan wajib diisi.',
            'pilihan.required_if'          => 'Keempat pilihan jawaban wajib diisi.',
            'pilihan.*.required_if'        => 'Semua pilihan (A sampai D) wajib diisi.',
            'jawaban_benar.required_if'    => 'Pilih satu jawaban yang benar.',
            'jawaban_essay.required_if'    => 'Kunci jawaban essay wajib diisi.',
            'kata_kunci.required_if'       => 'Kata kunci essay wajib diisi.',
        ]);

        $dasar = [
            'bab'        => $v['bab'],
            'pertanyaan' => $v['pertanyaan'],
            'pembahasan' => $v['pembahasan'] ?? null,
        ];

        if ($v['jenis'] === 'essay') {
            // "30, tiga puluh" -> ['30', 'tiga puluh']
            $kata = collect(explode(',', $v['kata_kunci']))
                ->map(fn ($k) => trim($k))
                ->filter()
                ->values()
                ->all();

            if (empty($kata)) {
                throw ValidationException::withMessages(['kata_kunci' => 'Isi minimal satu kata kunci.']);
            }

            return $dasar + [
                'pilihan'       => null,
                'jawaban_benar' => null,
                'jawaban_essay' => $v['jawaban_essay'],
                'kata_kunci'    => $kata,
            ];
        }

        return $dasar + [
            'pilihan'       => array_values($v['pilihan']),
            'jawaban_benar' => (int) $v['jawaban_benar'],
            'jawaban_essay' => null,
            'kata_kunci'    => null,
        ];
    }
}