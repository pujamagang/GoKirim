<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WithdrawalController extends Controller
{
    public function driverEarnings()
    {
        $orders = Order::where('driver_id', Auth::id())->get();
        return view('driver.earnings', compact('orders'));
    }

    public function store(Request $request)
    {
        $driverId = Auth::id();

        $request->validate([
            'amount'         => 'required|numeric|min:10000',
            'bank_name'      => 'required|string|max:100',
            'account_number' => 'required|string|max:50',
            'account_name'   => 'required|string|max:100',
        ], [
            'amount.required' => 'Jumlah penarikan wajib diisi.',
            'amount.numeric'  => 'Jumlah penarikan harus berupa angka.',
            'amount.min'      => 'Minimal penarikan Rp 10.000.',
            'bank_name.required'      => 'Bank / e-wallet wajib dipilih.',
            'account_number.required' => 'Nomor rekening wajib diisi.',
            'account_name.required'   => 'Nama pemilik rekening wajib diisi.',
        ]);

        $saldo = self::getAvailableSaldo($driverId);

        Log::info("Withdrawal attempt", [
            'driver_id' => $driverId,
            'amount'    => $request->amount,
            'saldo'     => $saldo,
        ]);

        if ((float)$request->amount > $saldo) {
            return redirect()->back()
                ->with('error', '❌ Jumlah penarikan (Rp ' . number_format($request->amount) . ') melebihi saldo tersedia (Rp ' . number_format($saldo) . ').');
        }

        $hasPending = Withdrawal::where('driver_id', $driverId)
            ->where('status', 'pending')
            ->exists();

        if ($hasPending) {
            return redirect()->back()
                ->with('error', '⏳ Masih ada permintaan penarikan yang diproses. Tunggu hingga selesai.');
        }

        try {
            $withdrawal = new Withdrawal();
            $withdrawal->driver_id      = $driverId;
            $withdrawal->amount         = (float) $request->amount;
            $withdrawal->bank_name      = $request->bank_name;
            $withdrawal->account_number = $request->account_number;
            $withdrawal->account_name   = $request->account_name;
            $withdrawal->status         = 'pending';
            $withdrawal->save();

            Log::info("Withdrawal saved", ['id' => $withdrawal->id]);

            return redirect()->back()
                ->with('success', '✅ Permintaan penarikan Rp ' . number_format($request->amount) . ' berhasil diajukan! Admin akan memproses dalam 1x24 jam.');

        } catch (\Exception $e) {
            Log::error('Withdrawal store error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', '❌ Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function adminIndex()
    {
        $withdrawals = Withdrawal::with('driver')->latest()->get();
        return view('admin.withdrawals', compact('withdrawals'));
    }

    public function adminUpdate(Request $request, Withdrawal $withdrawal)
    {
        $request->validate([
            'action' => 'required|in:approved,rejected,transferred',
            'notes'  => 'nullable|string|max:500',
        ]);

        $withdrawal->status       = $request->action;
        $withdrawal->notes        = $request->notes;
        $withdrawal->processed_at = now();
        $withdrawal->save();

        $msg = match($request->action) {
            'approved'    => '✅ Penarikan disetujui.',
            'rejected'    => '❌ Penarikan ditolak.',
            'transferred' => '💸 Transfer dikonfirmasi — penarikan selesai.',
        };

        return redirect()->back()->with('success', $msg);
    }

    public static function getAvailableSaldo(int $driverId): float
    {
        $cashMethods = ['cash', 'tunai', 'cod'];
        $komisiPct   = 20;

        $orders = Order::where('driver_id', $driverId)
            ->where('status', 'selesai')
            ->get();

        $brutoOnline = $orders
            ->filter(fn($o) => !in_array(strtolower($o->payment_method ?? 'cash'), $cashMethods))
            ->sum('price');

        $nettoOnline = $brutoOnline * (1 - $komisiPct / 100);

        $totalWithdrawn = Withdrawal::where('driver_id', $driverId)
            ->whereIn('status', ['approved', 'transferred'])
            ->sum('amount');

        return max(0, $nettoOnline - (float)$totalWithdrawn);
    }
}