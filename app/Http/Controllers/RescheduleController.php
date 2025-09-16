<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\PemesananSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RescheduleController extends Controller
{
    public function form($id)
    {
        $pemesanan = Pemesanan::with('slots', 'meja')
            ->where('id_pelanggan', Auth::guard('pelanggan')->id())
            ->findOrFail($id);

        // Cek sudah reschedule sebelumnya
        if ($pemesanan->reschedule_count >= 1) {
            return redirect()->route('riwayat.pemesanan')
                ->with('error', 'Reschedule sudah pernah diajukan untuk pemesanan ini.');
        }

        // Cek minimal H-1 jam sebelum main
        $earliest = $pemesanan->slots
            ->map(fn($slot) => Carbon::parse($pemesanan->tanggal . ' ' . $slot->jam_mulai))
            ->min();

        if (Carbon::now()->greaterThanOrEqualTo($earliest->subHour())) {
            return redirect()->route('riwayat.pemesanan')
                ->with('error', 'Reschedule tidak bisa diajukan karena sudah melewati batas waktu (H-1 jam).');
        }

        return view('landingpage.reschedule_form', compact('pemesanan'));
    }

    public function submit(Request $request, $id)
    {
        $pemesanan = Pemesanan::with('slots')
            ->where('id_pelanggan', Auth::guard('pelanggan')->id())
            ->findOrFail($id);

        if ($pemesanan->reschedule_count >= 1) {
            return redirect()->back()->with('error', 'Reschedule sudah pernah diajukan.');
        }

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'slots'   => 'required|array|min:1',
        ]);

        $newTanggal = $validated['tanggal'];
        $newSlots   = $validated['slots'];

        // jumlah slot harus sama dengan sebelumnya
        if (count($newSlots) !== $pemesanan->slots->count()) {
            return redirect()->back()->with('error', 'Jumlah slot harus sama dengan booking sebelumnya.');
        }

        try {
            DB::beginTransaction();

            // hapus slot lama
            PemesananSlot::where('pemesanan_id', $pemesanan->id)->delete();

            // update pemesanan (hanya tanggal & reschedule_count)
            $pemesanan->tanggal = $newTanggal;
            $pemesanan->reschedule_count = $pemesanan->reschedule_count + 1;
            $pemesanan->save();

            // simpan slot baru (jam sama dengan input)
            foreach ($newSlots as $slot) {
                PemesananSlot::create([
                    'pemesanan_id' => $pemesanan->id,
                    'jam_mulai' => $slot['jam_mulai'],
                    'jam_akhir' => $slot['jam_akhir'],
                    'harga' => $slot['harga'],
                ]);
            }

            DB::commit();
            return redirect()->route('riwayat.pemesanan')->with('success', 'Reschedule berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
