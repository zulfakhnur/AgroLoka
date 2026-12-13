<?php

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

new class extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function siswa()
    {
        $query = DB::table('users')
            ->where('users.role', 'siswa')
            ->select([
                'users.id',
                'users.name',
                'users.email',
            ]);

        if (Schema::hasColumn('users', 'jenis_kelamin')) {
            $query->addSelect('users.jenis_kelamin');
        }

        if (Schema::hasColumn('users', 'status_aktif')) {
            $query->addSelect('users.status_aktif');
        }

        $query->addSelect([
            'rata_rata_nilai' => DB::table('hasil_kuis')
                ->selectRaw('AVG(nilai)')
                ->whereColumn('hasil_kuis.user_id', 'users.id'),
        ]);

        if (trim($this->search) !== '') {
            $cari = trim($this->search);

            $query->where(function ($q) use ($cari) {
                $q->where('users.name', 'like', "%{$cari}%")
                    ->orWhere('users.email', 'like', "%{$cari}%");
            });
        }

        return $query->orderBy('users.name')->paginate(10);
    }
};
?>

<div>
    <style>
        .data-siswa {
            background: #fff;
            border-radius: 18px;
            padding: 24px;
            margin: 30px 0;
            box-shadow: 0 5px 20px rgba(0,0,0,.05);
            scroll-margin-top: 30px;
        }

        .data-siswa h3 {
            color: #285c3a;
            font-size: 21px;
            margin: 0 0 6px;
        }

        .data-siswa .deskripsi {
            color: #777;
            margin-bottom: 20px;
        }

        .data-siswa input {
            width: 100%;
            max-width: 380px;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            margin-bottom: 18px;
        }

        .tabel-wrapper {
            overflow-x: auto;
        }

        .tabel-siswa {
            width: 100%;
            min-width: 700px;
            border-collapse: collapse;
        }

        .tabel-siswa th {
            background: #285c3a;
            color: white;
            padding: 13px;
            text-align: left;
        }

        .tabel-siswa td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            color: #444;
        }

        .tabel-siswa tr:hover td {
            background: #f8faf7;
        }

        .status-siswa {
            display: inline-block;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            background: #e5f5e9;
            color: #23713b;
        }

        .status-nonaktif {
            background: #fce8e8;
            color: #b42318;
        }

        .kosong {
            text-align: center;
            padding: 25px !important;
            color: #888 !important;
        }
    </style>

    <section class="data-siswa" id="siswa">
        <h3>Data Siswa</h3>

        <p class="deskripsi">
            Daftar akun siswa yang terdaftar di website AgroLoka.
        </p>

        <input
            type="search"
            wire:model.live.debounce.300ms="search"
            placeholder="Cari nama atau email siswa..."
        >

        <div class="tabel-wrapper">
            <table class="tabel-siswa">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Siswa</th>
                        <th>Email</th>
                        <th>Jenis Kelamin</th>
                        <th>Nilai Rata-rata</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($this->siswa as $index => $item)
                        <tr wire:key="siswa-{{ $item->id }}">
                            <td>{{ $this->siswa->firstItem() + $index }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->jenis_kelamin ?? '-' }}</td>
                            <td>
                                {{ $item->rata_rata_nilai !== null
                                    ? number_format((float) $item->rata_rata_nilai, 1)
                                    : 'Belum ada nilai' }}
                            </td>
                            <td>
                                @if ($item->status_aktif ?? true)
                                    <span class="status-siswa">Aktif</span>
                                @else
                                    <span class="status-siswa status-nonaktif">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="kosong">
                                Tidak ada data siswa ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $this->siswa->links() }}
    </section>
</div>
