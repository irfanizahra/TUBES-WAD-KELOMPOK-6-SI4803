@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="fw-bold mb-4">Riwayat Pesanan Saya</h3>

    @forelse($orders as $order)
    <div class="card mb-3 shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between">
            <span class="fw-bold">{{ $order->invoice_code }}</span>
            
            {{-- Badge Status --}}
            <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'cancelled' ? 'danger' : 'info') }}">
                {{ strtoupper($order->status) }}
            </span>
        </div>
        <div class="card-body">
            @foreach($order->orderItems as $item)
            <div class="d-flex justify-content-between align-it">
                <div>
                    <h6 class="mb-0">{{ $item->product->nama_produk }}</h6>
                    <small class="text-muted">{{ $item->quantity }} x Rp {{ number_format($item->price_at_purchase) }}</small>
                </div>

                {{-- TOMBOL REVIEW --}}
                {{-- Logika: Hanya muncul jika order COMPLETED --}}
                @if($order->status == 'completed')
                @php
                    // Cek apakah user sudah pernah review produk ini (TANPA cek order_id)
                $existingReview = \App\Models\Review::where('user_id', Auth::id())
                        ->where('product_id', $item->product_id)
                        ->first();
                @endphp

                @if($order->status == 'completed')
                @if (!$existingReview)
                    {{-- KONDISI 1: Belum diulas, tampilkan tombol Create --}}
                    {{-- FIX: Parameter route harus sesuai dengan definisi route /{id} --}}
                    <a href="{{ route('reviews.create', $item->product_id) }}" 
                    class="btn btn-sm btn-warning">
                        <i class="bi bi-star-fill me-1"></i> Tulis Ulasan
                    </a>
                @else
                    {{-- KONDISI 2: Sudah diulas, tampilkan tombol EDIT --}}
                    <a href="{{ route('reviews.edit', $existingReview->id) }}" 
                    class="btn btn-sm btn-outline-success">
                        <i class="bi bi-pencil-square me-1"></i> Edit Ulasan
                    </a>
                @endif
                @endif
            @endif
            </div>
            @endforeach
        </div>
    </div>
    @empty
        <div class="alert alert-info">Belum ada riwayat pesanan.</div>
    @endforelse
</div>
@endsection