<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentRequest;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirPosController extends Controller
{
    /**
     * Store a new transaction from POS.
     * Handles both cash and QRIS payment methods.
     */
    public function store(Request $request)
    {
        // Validate basic fields (the front‑end already sends cart data as JSON)
        // Validate incoming data. 'items' must be an array of cart items. 'payment_method' is required.
        // 'bayar' (uang terima) is required for cash payments and will be validated later.
        $data = $request->validate([
            'items' => 'required|array',
            'payment_method' => 'required|string|in:Tunai,QRIS',
            'bayar' => 'nullable|numeric', // optional for QRIS
        ]);

        // Compute total price from cart items
        $total = collect($data['items'])->reduce(function ($carry, $item) {
            return $carry + ($item['harga'] * $item['qty']);
        }, 0);

        // Determine bayar and kembalian based on payment method
        $bayar = $data['payment_method'] === 'Tunai' ? ($data['bayar'] ?? 0) : 0;
        $kembalian = $bayar - $total;
        if ($bayar < $total && $data['payment_method'] === 'Tunai') {
            return response()->json(['success' => false, 'message' => 'Uang terima kurang dari total.'], 400);
        }

        return DB::transaction(function () use ($data) {
            // Create the transaction record
            $transaksi = Transaksi::create([
                'kode_transaksi' => 'TRX'.time().rand(100, 999),
                'total_qty' => collect($data['items'])->sum('qty'),
                'total_harga' => $total,
                'bayar' => $bayar,
                'kembalian' => $kembalian,
                'payment_method' => $data['payment_method'],
                'payment_status' => $data['payment_method'] === 'Tunai' ? 'sukses' : 'pending',
                // other required columns can be filled with defaults or nulls
            ]);

            // TODO: Persist transaction details (pivot table) – omitted for brevity

            if ($data['payment_method'] === 'QRIS') {
                // Create a simulated payment request that expires in 60 seconds
                $payment = PaymentRequest::create([
                    'transaksi_id' => $transaksi->id,
                    'payment_url' => url('/kasir/pos/qris/pay/'.$transaksi->id), // placeholder
                    'expires_at' => Carbon::now()->addSeconds(60),
                    'status' => 'pending',
                ]);

                return response()->json([
                    'status' => 'pending',
                    'payment_id' => $payment->id,
                    'payment_url' => $payment->payment_url,
                ]);
            }

            // Cash – redirect straight to receipt
            return response()->json([
                'status' => 'success',
                'redirect' => route('kasir.pos.struk', $transaksi),
            ]);
        });
    }

    /**
     * Show the printable receipt.
     */
    public function showStruk(Transaksi $transaksi)
    {
        return view('kasir.pos.struk', compact('transaksi'));
    }

    /**
     * Poll QRIS payment status.
     * Returns JSON with current status: pending / sukses / dibatalkan.
     */
    public function qrisStatus($id)
    {
        $payment = PaymentRequest::findOrFail($id);

        // Simulate payment completion after half of the timeout for demo purposes
        if ($payment->status === 'pending' && Carbon::now()->greaterThanOrEqualTo($payment->expires_at->subSeconds(30))) {
            $payment->status = 'sukses';
            $payment->save();

            // Update the transaction record as paid
            $transaksi = $payment->transaksi;
            $transaksi->payment_status = 'sukses';
            $transaksi->save();
        }

        return response()->json([
            'status' => $payment->status,
            'redirect' => $payment->status === 'sukses'
                ? route('kasir.pos.struk', $payment->transaksi)
                : null,
        ]);
    }
}
