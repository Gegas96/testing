<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Lowongan;
use App\Models\TransaksiPendaftar;
use Illuminate\Http\Request;

class LowonganController extends Controller
{


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->role == 'guest') {
            $getData = TransaksiPendaftar::with('lowongan')->get();
            return view('pendaftar.index', compact('getData'));
        }

        $getData = Lowongan::with('departemen')->get();

        return view('lowongan.index', compact('getData'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $getDepartment = Department::all();

        return view('lowongan.create', compact('getDepartment'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'dept_id' => 'required',
            'posisi' => 'required',
            'quota' => 'required',
            'deskripsi' => 'required',
        ]);

        Lowongan::create($request->all());

        return redirect()->route('lowongan.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $getDataById = Lowongan::find($id);

        return view('lowongan.show', compact('getDataById'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $getDataById = Lowongan::find($id);
        $getDepartment = Department::all();
        return view('lowongan.edit', compact('getDataById', 'getDepartment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'dept_id' => 'required',
            'posisi' => 'required',
            'quota' => 'required',
            'deskripsi' => 'required',
        ]);

        $getDataById = Lowongan::find($id);
        $getDataById->update($request->all());

        return redirect()->route('lowongan.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $getDataById = Lowongan::find($id);
        $getDataById->delete();

        return redirect()->route('lowongan.index');
    }
}
