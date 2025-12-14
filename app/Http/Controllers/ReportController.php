<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Lowongan;
use App\Models\TransaksiPendaftar;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $getDataSummaryPerDepartment = [];

        $getLowongan = lowongan::with('departemen')->get();

        $data = [];
        foreach ($getLowongan as $lowongan) {
             $data[$lowongan->id] = [
                'name' => $lowongan->departemen->name,
                'quota' => $lowongan->quota,
                'pending' => TransaksiPendaftar::where('status', 'P')->where('id_lowongan', $lowongan->id)->count(),
                'approve' => TransaksiPendaftar::where('status', 'A')->where('id_lowongan', $lowongan->id)->count(),
                'reject' => TransaksiPendaftar::where('status', 'R')->where('id_lowongan', $lowongan->id)->count(),
             ];
        }


        $getPendaftarA = TransaksiPendaftar::where('status', 'A')->count();
        $getPendaftarP = TransaksiPendaftar::where('status', 'P')->count();
        $getPendaftarR = TransaksiPendaftar::where('status', 'R')->count();

        $getCountPendaftar = [
            'A' => $getPendaftarA,
            'P' => $getPendaftarP,
            'R' => $getPendaftarR,
            'total' => $getPendaftarA + $getPendaftarP + $getPendaftarR
        ];

        return view('report.index', compact('getCountPendaftar', 'data'));
    }
}
