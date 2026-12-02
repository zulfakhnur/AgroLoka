<?php

namespace App\Http\Controllers;

use App\Models\Subbab;
use App\Models\Materi;
use Illuminate\Http\Request;

class MateriController extends Controller
{
    public function index()
    {
        $subbabs = Subbab::where('aktif', true)
            ->withCount('materis')
            ->orderBy('urutan')
            ->get();

        return view('materi.index', compact('subbabs'));
    }

    public function show($slug)
    {
        $subbab = Subbab::where('slug', $slug)
            ->where('aktif', true)
            ->with([
                'materis' => function ($query) {
                    $query->orderBy('urutan');
                }
            ])
            ->firstOrFail();

        $subbabSebelumnya = Subbab::where('aktif', true)
            ->where('urutan', '<', $subbab->urutan)
            ->orderByDesc('urutan')
            ->first();

        $subbabBerikutnya = Subbab::where('aktif', true)
            ->where('urutan', '>', $subbab->urutan)
            ->orderBy('urutan')
            ->first();

        return view('materi.show', compact(
            'subbab',
            'subbabSebelumnya',
            'subbabBerikutnya'
        ));
    }
}
