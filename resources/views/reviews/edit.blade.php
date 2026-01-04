@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            
            {{-- Tombol Kembali --}}
            <a href="{{ route('orders.index') }}" class="text-decoration-none text-muted mb-3 d-inline-block">
                <i class="bi bi-arrow-left"></i> Kembali ke Riwayat
            </a>

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                {{-- Header Warna --}}
                <div class="card-header bg-warning text-white text-center py-4 position-relative">
                    <h4 class="fw-bold mb-0">Edit Ulasan Anda</h4>
                    <p class="mb-0 opacity-75">Perbarui penilaian dan komentar Anda</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    
                    {{-- Preview Produk --}}
                    {{-- Kita menggunakan relasi review->product untuk mendapatkan data produk --}}
                    <div class="d-flex align-items-center mb-4 p-3 bg-light rounded-3">
                        <img src="{{ $review->product->foto_produk ? asset('storage/' . $review->product->foto_produk) : 'https://placehold.co/100x100' }}" 
                             alt="{{ $review->product->nama_produk }}" 
                             class="rounded-3 me-3 object-fit-cover" 
                             style="width: 70px; height: 70px;">
                        <div>
                            <h6 class="fw-bold mb-1">{{ $review->product->nama_produk }}</h6>
                            <p class="text-muted small mb-0">{{ Str::limit($review->product->deskripsi_produk, 60) }}</p>
                        </div>
                    </div>

                    {{-- Form Review Edit --}}
                    <form action="{{ route('reviews.update', $review->id) }}" method="POST">
                        @csrf
                        @method('PUT') {{-- Penting untuk metode UPDATE --}}
                        <input type="hidden" name="product_id" value="{{ $review->product_id }}">

                        {{-- Input Rating Bintang Interaktif --}}
                        <div class="mb-4 text-center">
                            <label class="form-label fw-bold text-muted small text-uppercase">Rating Kepuasan</label>
                            
                            <div class="star-rating d-flex justify-content-center flex-row-reverse gap-2">
                                {{-- Pastikan 'checked' berdasarkan rating saat ini --}}
                                @for ($i = 5; $i >= 1; $i--)
                                    <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" 
                                           @if ($review->rating == $i) checked @endif required />
                                    <label for="star{{ $i }}" title="{{ ['Sangat Buruk', 'Buruk', 'Cukup', 'Sangat Baik', 'Sempurna'][$i-1] }}"><i class="bi bi-star-fill display-6"></i></label>
                                @endfor
                            </div>
                            <div class="mt-2 text-warning fw-bold" id="rating-text">
                                {{-- Tampilkan teks rating awal --}}
                                {{ ['1' => 'Sangat Buruk 😞', '2' => 'Buruk 🙁', '3' => 'Cukup 😐', '4' => 'Enak! 😋', '5' => 'Sempurna! 😍'][$review->rating] }}
                            </div>
                        </div>

                        {{-- Input Komentar --}}
                        <div class="mb-4">
                            <label for="komentar" class="form-label fw-bold text-muted small text-uppercase">Ulasan Anda</label>
                            <textarea name="komentar" id="komentar" rows="4" 
                                      class="form-control bg-light border-0" 
                                      placeholder="Ceritakan pengalaman Anda..." required>{{ old('komentar', $review->komentar) }}</textarea>
                        </div>

                        {{-- Tombol Submit --}}
                        <button type="submit" class="btn btn-warning w-100 py-3 fw-bold rounded-pill shadow-sm transition-btn">
                            Perbarui Ulasan <i class="bi bi-arrow-clockwise ms-2"></i>
                        </button>

                    </form>
                    {{-- Tombol dan Form Hapus Ulasan (DELETE) --}}
                    <div class="mt-4 pt-4 border-top text-center">
                        <p class="text-muted small mb-3">Jika ulasan ini tidak lagi relevan, Anda bisa menghapusnya secara permanen.</p>
                        <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin MENGHAPUS ulasan ini? Aksi ini tidak dapat dibatalkan.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100 rounded-pill transition-btn-danger">
                                <i class="bi bi-trash"></i> Hapus Ulasan Ini
                            </button>
                        </form>
                    </div>

                </div> {{-- End Card Body --}}
            </div> {{-- End Card --}}
        </div>
    </div>
</div>


{{-- CSS & SCRIPT SAMA DENGAN create.blade.php --}}
<style>
    /* ... (Tambahkan kembali CSS yang ada di create.blade.php) ... */
    .star-rating input {
        display: none;
    }

    .star-rating label {
        color: #e4e5e9;
        cursor: pointer;
        transition: color 0.2s;
    }

    .star-rating label:hover,
    .star-rating label:hover ~ label {
        color: #ffc107; /* Warna Kuning Bootstrap */
    }

    .star-rating input:checked ~ label {
        color: #ffc107;
    }

    .star-rating label:hover {
        transform: scale(1.1);
    }

    .transition-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 193, 7, 0.3) !important;
    }
    .transition-btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3) !important;
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ratingText = document.getElementById('rating-text');
        const stars = document.querySelectorAll('.star-rating input');
        
        const messages = {
            1: "Sangat Buruk 😞",
            2: "Buruk 🙁",
            3: "Cukup 😐",
            4: "Enak! 😋",
            5: "Sempurna! 😍"
        };

        stars.forEach(star => {
            star.addEventListener('change', function() {
                ratingText.textContent = messages[this.value];
            });
        });
    });
</script>
@endsection