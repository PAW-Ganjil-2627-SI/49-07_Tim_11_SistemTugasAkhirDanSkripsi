<?php

namespace App\Http\Controllers;

use App\Models\BidangMinat;
use App\Models\Pengajuan;
use App\Models\Periode;
use App\Models\TopikDosen;
use App\Models\TopikMandiri;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $periode = Periode::aktifSaja();
        $data = ['periode' => $periode];

        if ($user->role === 'admin') {
            $data += [
                'jmlBidang' => BidangMinat::count(),
                'jmlTopik' => TopikDosen::count(),
                'jmlDosen' => User::where('role', 'dosen')->count(),
                'jmlMahasiswa' => User::where('role', 'mahasiswa')->count(),
                'jmlDiterima' => Pengajuan::where('status', 'diterima')->count() + TopikMandiri::where('status', 'diterima')->count(),
                'jmlDitangguhkan' => TopikDosen::where('status', 'ditangguhkan')->count(),
            ];
        } elseif ($user->role === 'dosen') {
            $topikIds = TopikDosen::where('dosen_id', $user->id)->pluck('id');
            $data += [
                'jmlTopik' => $topikIds->count(),
                'pengajuanMenunggu' => Pengajuan::whereIn('topik_dosen_id', $topikIds)->where('status', 'menunggu')->count(),
                'mandiriMenunggu' => TopikMandiri::where('dosen_id', $user->id)->where('status', 'menunggu')->count(),
                'mhsDiterima' => Pengajuan::whereIn('topik_dosen_id', $topikIds)->where('status', 'diterima')->count()
                    + TopikMandiri::where('dosen_id', $user->id)->where('status', 'diterima')->count(),
            ];
        } else {
            $data += [
                'pengajuan' => Pengajuan::with('topik.dosen')->where('mahasiswa_id', $user->id)->latest()->get(),
                'mandiri' => TopikMandiri::with('dosen')->where('mahasiswa_id', $user->id)->latest()->get(),
            ];
        }

        return view('dashboard.index', $data);
    }
}
