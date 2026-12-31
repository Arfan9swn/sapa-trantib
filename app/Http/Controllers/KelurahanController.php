<?php

namespace App\Http\Controllers;

use App\Http\Requests\KelurahanRequest;
use App\Models\Kelurahan;
use App\Models\Reps;
use App\Models\RT;
use App\Models\NewResidenceReport;
use Illuminate\Http\Request;

class KelurahanController extends Controller
{
    /** Display a listing of the resource. */
    public function index(Request $request)
    {
        $query = Kelurahan::withCount('rts')->withCount('reports')->withCount('newResidenceReports');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%'.$search.'%')
                    ->orWhere('kode', 'like', '%'.$search.'%');
            });
        }

        $kelurahans = $query->orderBy('nama')->paginate(15)->withQueryString();

        return view('kelurahans.index', compact('kelurahans', 'request'));
    }

    /** Show the form for creating a new resource. */
    public function create()
    {
        return view('kelurahans.create');
    }

    /** Store a newly created resource in storage. */
    public function store(KelurahanRequest $request)
    {
        $validated = $request->validated();

        Kelurahan::create($validated);

        return redirect()->route('kelurahans.index')
            ->with('success', 'Kelurahan berhasil ditambahkan.');
    }

    /** Display the specified resource. */
    public function show(Kelurahan $kelurahan)
    {
        $kelurahan->load(['rts', 'reports', 'newResidenceReports'])
            ->loadCount(['rts', 'reports', 'newResidenceReports']);

        return view('kelurahans.show', compact('kelurahan'));
    }

    /** Show the form for editing the specified resource. */
    public function edit(Kelurahan $kelurahan)
    {
        return view('kelurahans.edit', compact('kelurahan'));
    }

    /** Update the specified resource in storage. */
    public function update(KelurahanRequest $request, Kelurahan $kelurahan)
    {
        $kelurahan->update($request->validated());

        return redirect()->route('kelurahans.index')
            ->with('success', 'Kelurahan berhasil diperbarui.');
    }

    /** Remove the specified resource from storage. */
    public function destroy(Kelurahan $kelurahan)
    {
        if ($kelurahan->rts()->exists()) {
            return back()->with('error',
                'Kelurahan tidak dapat dihapus karena masih memiliki data RT.');
        }

        if (Reps::where('kelurahan_id', $kelurahan->kelurahan_id)->exists()
            || NewResidenceReport::where('kelurahan_id', $kelurahan->kelurahan_id)->exists()) {
            return back()->with('error',
                'Kelurahan tidak dapat dihapus karena masih memiliki laporan.');
        }

        $kelurahan->delete();

        return redirect()->route('kelurahans.index')
            ->with('success', 'Kelurahan berhasil dihapus.');
    }
}
