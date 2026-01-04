<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // ADMIN: List semua review
    public function index()
    {
        // Pastikan hanya admin yang bisa akses (sebaiknya dilindungi via Middleware di Route juga)
        $reviews = Review::with('user', 'product')->latest()->get();
        return view('reviews.index_admin', compact('reviews'));
    }

    // Menampilkan Form Review (Customer)
    public function create($product_id)
    {
        $product = Product::findOrFail($product_id);

        $existingReview = Review::where('user_id', Auth::id())
                                ->where('product_id', $product_id)
                                ->first();

        if ($existingReview) {
            // Jika sudah ada, arahkan ke edit
            return redirect()->route('reviews.edit', $existingReview->id)->with('info', 'Anda sudah mengulas produk ini, silakan edit ulasan Anda.');
        }

        return view('reviews.create', compact('product'));
    }

    // Menyimpan Review (Customer)
    public function store(Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|min:5',
            'product_id' => 'required|exists:products,id',
        ]);

        // Cek duplikasi
        $existingReview = Review::where('user_id', Auth::id())
                                ->where('product_id', $request->product_id)
                                ->exists();

        if ($existingReview) {
            return redirect()->route('orders.index')->with('error', 'Anda sudah mengulas produk ini.');
        }

        Review::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
            'rating' => $request->rating,
            'komentar' => $request->komentar
        ]);

        return redirect()->route('orders.index')->with('success', 'Terima kasih atas ulasan Anda!');
    }

    // [FIX]: Edit menggunakan Review ID ($id), bukan Product ID
    public function edit($id)
    {
        $review = Review::where('id', $id)
                        ->where('user_id', Auth::id())
                        ->firstOrFail();

        // Kita perlu data product untuk tampilan (biasanya bisa via relasi)
        // Pastikan model Review punya function product()
        return view('reviews.edit', compact('review'));
    }

    // [FIX]: Update menggunakan Review ID ($id)
    public function update(Request $request, $id)
    {
        $review = Review::where('id', $id)
                        ->where('user_id', Auth::id())
                        ->firstOrFail();

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|min:5',
        ]);

        $review->update([
            'rating' => $request->rating,
            'komentar' => $request->komentar
        ]);

        return redirect()->route('orders.index')->with('success', 'Ulasan berhasil diperbarui!');
    }

    // [FIX]: Delete menggunakan Review ID ($id)
    public function destroy($id)
    {
        // Coba cari sebagai milik user dulu
        $review = Review::where('id', $id)->firstOrFail();

        // Logika Authorization sederhana:
        // Jika bukan pemilik DAN bukan admin, tolak.
        // Asumsi: Admin bisa delete review siapa saja (via route admin), User cuma punya sendiri.
        // Di sini kita cek apakah request datang dari User pemilik atau Admin (jika ada properti isAdmin/role)
        
        $user = Auth::user();
        
        // Cek kepemilikan
        if ($review->user_id !== $user->id) {
            // Jika bukan pemilik, cek apakah dia admin? 
            // Kalau sistem pakai middleware 'Admin', biasanya controller ini aman jika route dipisah.
            // Namun untuk safety kita cek role jika perlu, atau kita asumsikan destroy ini dipanggil oleh User di profile mereka.
            // Untuk Admin delete, mungkin butuh method terpisah atau logika bypass di sini.
            
            // Mari kita lihat Route. Route destroy ini ada di middleware auth biasa.
            // Jadi ini asumsinya untuk USER menghapus review sendiri.
            
            // Tapi untuk Admin, kita juga butuh delete.
            // Solusi: Cek Role.
            
            if ($user->role !== 'admin' && $user->role !== 'manager') { // Sesuaikan nama kolom role di DB User
                 abort(403, 'Unauthorized action.');
            }
        }

        $review->delete();

        // Redirect ke halaman yang sesuai agar tidak 404 (karena 'back' adalah halaman edit yang itemnya sudah terhapus)
        if ($user->role === 'admin' || $user->role === 'manager') {
            return redirect()->route('reviews.index_admin')->with('success', 'Ulasan berhasil dihapus.');
        }

        return redirect()->route('orders.index')->with('success', 'Ulasan berhasil dihapus.');
    }
}
    