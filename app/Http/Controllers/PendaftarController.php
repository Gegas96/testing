<?php

namespace App\Http\Controllers;

use App\Models\Lowongan;
use App\Models\TransaksiPendaftar;
use Illuminate\Http\Request;

class PendaftarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $getData = TransaksiPendaftar::with('lowongan')->get();
        return view('pendaftar.index', compact('getData'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $getLowongan = Lowongan::all();
        return view('pendaftar.create', compact('getLowongan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $request->validate([
        //     'id_lowongan' => 'required',
        //     'name' => 'required',
        //     'gender' => 'required',
        //     'dob' => 'required',
        //     'address' => 'required',
        //     'no_telp' => 'required',
        //     'university' => 'required',
        //     'major' => 'required',
        //     'ipk' => 'required',
        //     'path_cv' => 'required',
        // ]);
        $data = [
            'id_lowongan' => $request->id_lowongan,
            'name' => $request->name,
            'gender' => $request->gender,
            'dob' => $request->dob,
            'address' => $request->address,
            'no_telp' => $request->no_telp,
            'university' => $request->university,
            'major' => $request->major,
            'ipk' => $request->ipk,
            'path_cv' => $request->path_cv
        ];

        TransaksiPendaftar::create($data);

        return redirect()->route('pendaftar.index');
    }

    public function approve(Request $request, string $id)
    {
        $pendaftar = TransaksiPendaftar::find($id);
        $pendaftar->status = 'A';
        $pendaftar->save();

        return redirect()->route('pendaftar.index');
    }

    public function reject(Request $request, string $id)
    {
        $pendaftar = TransaksiPendaftar::find($id);
        $pendaftar->status = 'R';
        $pendaftar->save();

        return redirect()->route('pendaftar.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
