<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Order;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    // 1. Validasi input (layanan apa, berapa banyak, dll)
    $validated = $request->validate([
        'service_id' => 'required|exists:services,id',
        'weight' => 'required|numeric|min:1',
        // tambahkan validasi lain
    ]);

    // 2. Hitung total harga
    // (Ambil harga layanan dari database, kalikan dengan berat)
    $service = Service::find($validated['service_id']);
    $totalPrice = $service->price_per_kg * $validated['weight'];

    // 3. Simpan pesanan ke database
    $order = Order::create([
        'user_id' => $request->user()->id, // Ambil ID user yang sedang login
        'total_price' => $totalPrice,
        'status' => 'Antri', // Status awal
        // data lain
    ]);

    // 4. Simpan detail pesanan (Order Item)
    $order->items()->create([
        'service_id' => $service->id,
        'weight' => $validated['weight'],
        'price' => $totalPrice,
    ]);

    // 5. Kembalikan respons sukses dalam format JSON
    return response()->json([
        'message' => 'Pesanan berhasil dibuat',
        'order' => $order
    ], 201);
}
}
