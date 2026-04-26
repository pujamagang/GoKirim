<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PaymentProofController extends Controller
{
    /**
     * Upload bukti pembayaran oleh customer.
     * POST /pesanan/{order}/upload-bukti
     */
    public function upload(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }

        if ($order->isPaid()) {
            return back()->with('info', 'Pesanan sudah lunas, tidak perlu upload ulang.');
        }

        if ($order->payment_method === 'cash') {
            return back()->with('error', 'Metode pembayaran cash tidak memerlukan bukti transfer.');
        }

        $request->validate([
            'bukti_pembayaran' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],
        ], [
            'bukti_pembayaran.required' => 'Harap pilih file bukti pembayaran.',
            'bukti_pembayaran.mimes'    => 'Format file harus JPG, PNG, atau PDF.',
            'bukti_pembayaran.max'      => 'Ukuran file maksimal 5 MB.',
        ]);

        try {
            $file     = $request->file('bukti_pembayaran');
            $resi     = $order->resi ?? 'ORD' . $order->id;
            $filename = 'bukti_' . $resi . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $path     = $file->storeAs('payment_proofs', $filename, 'public');

            if (!$path) {
                return back()->with('error', 'Gagal menyimpan file. Pastikan folder storage dapat ditulis.');
            }

            // Cek apakah sudah ada payment record untuk order ini
            $existing = DB::table('payments')->where('order_id', $order->id)->first();

            // Hapus file lama jika ada
            if ($existing && $existing->bukti_pembayaran) {
                if (Storage::disk('public')->exists($existing->bukti_pembayaran)) {
                    Storage::disk('public')->delete($existing->bukti_pembayaran);
                }
            }

            if ($existing) {
                // UPDATE record yang sudah ada — cara yang terbukti bekerja
                DB::table('payments')
                    ->where('order_id', $order->id)
                    ->update([
                        'bukti_pembayaran'          => $path,
                        'payment_proof_uploaded_at' => now(),
                        'status'                    => 'menunggu_verifikasi',
                        'updated_at'                => now(),
                    ]);
            } else {
                // INSERT record baru jika belum ada
                DB::table('payments')->insert([
                    'order_id'                  => $order->id,
                    'user_id'                   => $order->user_id,
                    'amount'                    => $order->price,
                    'method'                    => $order->payment_method,
                    'status'                    => 'menunggu_verifikasi',
                    'bukti_pembayaran'          => $path,
                    'payment_proof_uploaded_at' => now(),
                    'created_at'                => now(),
                    'updated_at'                => now(),
                ]);
            }

            return back()->with('success', '✅ Bukti pembayaran berhasil diupload! Admin akan memverifikasi dalam 1×24 jam.');

        } catch (\Exception $e) {
            Log::error('Upload bukti pembayaran gagal: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Hapus bukti pembayaran oleh customer.
     * DELETE /pesanan/{order}/hapus-bukti
     */
    public function destroy(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $payment = DB::table('payments')->where('order_id', $order->id)->first();

        if ($payment && $payment->bukti_pembayaran) {
            if (Storage::disk('public')->exists($payment->bukti_pembayaran)) {
                Storage::disk('public')->delete($payment->bukti_pembayaran);
            }

            DB::table('payments')
                ->where('order_id', $order->id)
                ->update([
                    'bukti_pembayaran'          => null,
                    'payment_proof_uploaded_at' => null,
                    'status'                    => 'pending',
                    'updated_at'                => now(),
                ]);
        }

        return back()->with('info', 'Bukti pembayaran dihapus. Silakan upload ulang.');
    }

    /**
     * Admin memverifikasi bukti pembayaran.
     * PATCH /admin/payments/{payment}/verifikasi
     */
    public function verifikasi(Request $request, Payment $payment)
    {
        $request->validate([
            'action'  => 'required|in:setujui,tolak',
            'catatan' => 'nullable|string|max:255',
        ]);

        if ($request->action === 'setujui') {
            DB::table('payments')->where('id', $payment->id)->update([
                'status'     => 'lunas',
                'paid_at'    => now(),
                'updated_at' => now(),
            ]);

            // Jika order masih pending, ubah ke diproses
            if ($payment->order && $payment->order->status === 'pending') {
                DB::table('orders')->where('id', $payment->order_id)->update([
                    'status'     => 'diproses',
                    'updated_at' => now(),
                ]);
            }

            return back()->with('success', '✅ Pembayaran berhasil diverifikasi dan disahkan.');
        }

        // Tolak — file tetap disimpan untuk riwayat
        DB::table('payments')->where('id', $payment->id)->update([
            'status'     => 'ditolak',
            'updated_at' => now(),
        ]);

        return back()->with('error', '❌ Bukti pembayaran ditolak. Customer perlu upload ulang.');
    }
}