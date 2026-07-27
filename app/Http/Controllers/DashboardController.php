<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\RekomendasiMenu;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $stats = [];

        if ($user->hasRole('admin')) {
            $stats = [
                'total_users'     => User::count(),
                'total_pengelola' => User::role('Pengelola Bahan')->count(),
                'total_ahli_gizi' => User::role('ahli gizi')->count(),
                'total_cdp'       => User::role('CDP')->count(),
                'total_sppg'      => User::role('Kepala SPPG')->count(),
            ];
        }

        if ($user->hasRole('Pengelola Bahan')) {
            $stats = [
                'total_bahan' => Bahan::count(),
                'stok_habis'  => Bahan::where('stok', '<=', 0)->count(),
            ];
        }

        if ($user->hasRole('ahli gizi')) {
            $stats = [
                'total_rekomendasi' => RekomendasiMenu::where('ahli_gizi_id', $user->id)->count(),
                'pending'           => RekomendasiMenu::where('ahli_gizi_id', $user->id)->where('status', 'pending')->count(),
                'disetujui'         => RekomendasiMenu::where('ahli_gizi_id', $user->id)->where('status', 'disetujui_akhir')->count(),
                'ditolak'           => RekomendasiMenu::where('ahli_gizi_id', $user->id)->whereIn('status', ['ditolak_cdp', 'ditolak_sppg'])->count(),
            ];
            $rekomendasis_list = RekomendasiMenu::where('ahli_gizi_id', $user->id)->orderByDesc('id')->take(5)->get();
            $stats['rekomendasis_list'] = $rekomendasis_list;
        }

        if ($user->hasRole('CDP')) {
            $stats = [
                'pending'        => RekomendasiMenu::where('status', 'pending')->count(),
                'disetujui_cdp'  => RekomendasiMenu::where('status', 'disetujui_cdp')->count(),
                'ditolak_cdp'    => RekomendasiMenu::where('status', 'ditolak_cdp')->count(),
            ];
            $rekomendasis_list = RekomendasiMenu::where('status', 'disetujui_akhir')->orderByDesc('id')->get();
            $stats['rekomendasis_list'] = $rekomendasis_list;
        }

        if ($user->hasRole('Kepala SPPG')) {
            $stats = [
                'menunggu_approval' => RekomendasiMenu::where('status', 'disetujui_cdp')->count(),
                'disetujui_akhir'   => RekomendasiMenu::where('status', 'disetujui_akhir')->count(),
                'ditolak_sppg'      => RekomendasiMenu::where('status', 'ditolak_sppg')->count(),
            ];
            $rekomendasis_list = RekomendasiMenu::orderByDesc('id')->get();
            $stats['rekomendasis_list'] = $rekomendasis_list;
        }

        return view('dashboard', compact('stats'));
    }
}
