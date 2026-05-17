<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter; // Untuk pencegahan brute force PIN
use Illuminate\Support\Facades\Storage;

class AspirationController extends Controller
{
    /**
     * Menampilkan daftar aspirasi dengan fitur Pencarian dan Filter.
     */
    public function index(Request $request)
    {
        $query = Aspiration::query();

        // Fitur Search Bar: Mencari berdasarkan kata kunci di judul atau konten
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                ->orWhere('content', 'like', '%' . $request->search . '%');
        }

        // Filter Kategori: Memudahkan pencarian berdasarkan rumpun isu 
        if ($request->has('category') && $request->category != 'Semua') {
            $query->where('category', $request->category);
        }

        $aspirations = $query->latest()->paginate(12); // Tampilan grid responsif 

        return view('aspirations.index', compact('aspirations'));
    }

    /**
     * Halaman Harapan Paling Populer: Mengurutkan berdasarkan dukungan tertinggi.
     */
    public function popular()
    {
        // Mengurutkan berdasarkan support_count tertinggi
        $aspirations = Aspiration::orderBy('support_count', 'desc')->paginate(12);

        return view('aspirations.popular', compact('aspirations'));
    }

    /**
     * Menyimpan aspirasi baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:Fasilitas Umum,Lingkungan,Transportasi,Keamanan',
            'content' => 'required|string',
            'pin' => 'required|digits:4',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        // LOGIKA PENYIMPANAN GAMBAR YANG BENAR
        if ($request->hasFile('image')) {
            // Simpan ke folder 'aspirations' di disk 'public'
            $path = $request->file('image')->store('aspirations', 'public');
            $validated['image'] = $path; // Menyimpan path seperti 'aspirations/namafile.jpg'
        }

        Aspiration::create($validated);

        return redirect()->route('aspirations.index')->with('success', 'Aspirasi berhasil dikirim!');
    }

    /**
     * Fitur Upvote: Menambah skor dukungan secara real-time.
     */
    public function upvote(Aspiration $aspiration)
    {
        // Menambah jumlah dukungan 
        // Catatan: Proteksi double-vote dilakukan di frontend via LocalStorage 
        $aspiration->increment('support_count');

        return response()->json(['success' => true, 'count' => $aspiration->support_count]);
    }

    /**
     * Update konten aspirasi menggunakan verifikasi PIN.
     */
    public function update(Request $request, Aspiration $aspiration)
    {
        // Pencegahan Brute Force PIN menggunakan Rate Limiting Laravel 
        $executed = RateLimiter::attempt('check-pin:' . $aspiration->id, 5, function () use ($request, $aspiration) {
            if ($request->pin === $aspiration->pin) {
                $aspiration->update($request->only(['title', 'content', 'category']));
                return true;
            }
            return false;
        });

        if (!$executed) {
            return back()->withErrors(['pin' => 'PIN salah atau terlalu banyak percobaan.']);
        }

        return redirect()->back()->with('success', 'Aspirasi berhasil diperbarui!');
    }

    /**
     * Penghapusan aspirasi (Soft Delete) dengan verifikasi PIN.
     */
    public function destroy(Request $request, Aspiration $aspiration)
    {
        // Verifikasi PIN sebelum menghapus 
        if ($request->pin !== $aspiration->pin) {
            return back()->withErrors(['pin' => 'PIN tidak cocok!']);
        }

        // Menggunakan Soft Deletes agar data tetap ada di database untuk admin 
        $aspiration->delete();

        return redirect()->route('aspirations.index')->with('success', 'Aspirasi berhasil dihapus.');
    }
}