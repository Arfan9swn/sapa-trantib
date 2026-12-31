<?php

namespace App\Http\Controllers;

use App\Models\RT;
use Illuminate\Http\Request;

class RTController extends Controller
{
    /** Display a listing of the resources. */
    public function index(Request $request)
    {
        $query = RT::with('kelurahan')->orderBy('rt_number');

        if ($request->filled('kelurahan_id')) {
            $query->where('kelurahan_id', $request->kelurahan_id);
        }

        $rts = $query->paginate(15)->withQueryString();
        $kelurahans = \App\Models\Kelurahan::active()->orderBy('nama')->get();

        return view("rts.index", compact("rts", "kelurahans", "request"));
    }

    /** Get RTs for a kelurahan (AJAX). */
    public function getRts(Request $request)
    {
        $kelurahanId = $request->query('kelurahan_id');
        $rts = RT::where('kelurahan_id', $kelurahanId)
            ->orderBy('rt_number')
            ->get();

        return response()->json($rts);
    }

    /** Show the form for creating a new resource. */
    public function create()
    {
        return view("rts.create");
    }

    /** Store a newly created resource in storage. */
    public function store(Request $request)
    {
        $validated = $request->validate([
            "kelurahan_id" => ["required", "exists:kelurahans,kelurahan_id"],
            "rt_number" => ["required", "string", "digits:3", "unique:rts,rt_number,,rt_id,kelurahan_id," . $request->input("kelurahan_id")],
            "head_name" => "required|string|max:50",
        ]);

        RT::create($validated);

        return redirect()->route("rts.index")
            ->with("success", "RT berhasil ditambahkan.");
    }

    /** Display the specified resource. */
    public function show(RT $rt)
    {
        //
    }

    /** Show the form for editing the specified resource. */
    public function edit(RT $rt)
    {
        return view("rts.edit", compact("rt"));
    }

    /** Update the specified resource in storage. */
    public function update(Request $request, RT $rt)
    {
        $validated = $request->validate([
            "kelurahan_id" => ["required", "exists:kelurahans,kelurahan_id"],
            "rt_number" => "required|string|max:10|unique:rts,rt_number," . $rt->rt_id . ",rt_id,kelurahan_id," . $request->input("kelurahan_id"),
            "head_name" => "required|string|max:50",
            "population" => "required|integer|min:0",
            "reports_reported" => "required|integer|min:0",
            "report_type" => "required|in:category,subcategory",
        ]);

        $rt->update($validated);

        return redirect()->route("rts.index")
            ->with("success", "RT berhasil diperbarui.");
    }

    /** Remove the specified resource from storage. */
    public function destroy(RT $rt)
    {
        $rt->delete();

        return redirect()->route("rts.index")
            ->with("success", "RT berhasil dihapus.");
    }
}