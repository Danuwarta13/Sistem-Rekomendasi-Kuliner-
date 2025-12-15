<?php

namespace App\Http\Controllers;


use App\Models\Kuliner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Menerima parameter pencarian dari query string
        $query = Kuliner::query();

        if ($request->filled('q')) {
            $query->where('nama', 'like', '%' . $request->q . '%');
        }

        $kuliners = $query->paginate(10)->withQueryString(); // Supaya query pencarian tetap saat ganti halaman

        return view('dashboards.admins.index', [
            'kuliners' => $kuliners,
            'search' => $request->q,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboards.admins.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // Validasi data yang masuk
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'rating' => 'required|numeric|min:0|max:5',
            'harga_min' => 'required|numeric',
            'harga_max' => 'required|numeric',
            'lokasi' => 'required|string|max:255',
            'waktu_buka' => 'required|date_format:H:i',
            'waktu_tutup' => 'required|date_format:H:i',
            'maps_link' => 'nullable|url',
            'link_pesan' => 'nullable|url',
            'link_foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Validasi file foto
        ]);


        // Menyimpan data kuliner baru
        $kuliner = new Kuliner();
        $kuliner->nama = $validated['nama'];
        $kuliner->kategori = $validated['kategori'];
        $kuliner->rating = $validated['rating'];
        $kuliner->harga_min = $validated['harga_min'];
        $kuliner->harga_max = $validated['harga_max'];
        $kuliner->lokasi = $validated['lokasi'];
        $kuliner->waktu_buka = $validated['waktu_buka'];
        $kuliner->waktu_tutup = $validated['waktu_tutup'];
        $kuliner->maps_link = $validated['maps_link'];
        $kuliner->link_pesan = $validated['link_pesan'];

        // Menangani upload foto jika ada
        if ($request->hasFile('link_foto')) {
            // Menyimpan file gambar ke folder 'kuliner' di dalam public storage
            $imagePath = $request->file('link_foto')->store('kuliner', 'public');
            $kuliner->link_foto = $imagePath; // Menyimpan path gambar ke database
        }

        // Simpan data kuliner
        $kuliner->save();

        // Redirect atau kembali dengan pesan sukses
        return redirect()->route('admin.index')->with('success', 'Data kuliner berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $kuliner = Kuliner::findOrFail($id);

        return view('dashboards.admins.show', [
            'kuliner' => $kuliner,
            'title' => 'Detail Kuliner'
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $kuliner = Kuliner::findOrFail($id);
        return view('dashboards.admins.edit', compact('kuliner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  $id)
    {
        $kuliner = Kuliner::findOrFail($id);

        // Simpan path lama sebelum ditimpa
        $oldPhoto = $kuliner->link_foto;

        // Validasi data
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'rating' => 'required|numeric|min:0|max:5',
            'harga_min' => 'required|numeric',
            'harga_max' => 'required|numeric',
            'lokasi' => 'required|string|max:255',
            'waktu_buka' => 'required',
            'waktu_tutup' => 'required',
            'maps_link' => 'nullable|url',
            'link_pesan' => 'nullable|url',
            'link_foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Update data biasa
        $kuliner->fill($validated);

        // Ganti foto jika ada upload baru
        if ($request->hasFile('link_foto')) {


            // Simpan foto baru
            $imagePath = $request->file('link_foto')->store('kuliner', 'public');
            $kuliner->link_foto = $imagePath;

            // Hapus foto lama (setelah disimpan path barunya)
            if ($oldPhoto && Storage::disk('public')->exists($oldPhoto)) {
                Storage::disk('public')->delete($oldPhoto);
                // logger("File lama berhasil dihapus: $oldPhoto");
            }
            // } else {
            //     logger("File tidak ditemukan atau tidak bisa dihapus: $oldPhoto");
            // }
        }
        $kuliner->save();

        return redirect()->route('admin.index')->with('success', 'Data kuliner berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $kuliner = Kuliner::findOrFail($id);

        // Hapus file gambar jika ada
        if ($kuliner->link_foto && Storage::disk('public')->exists($kuliner->link_foto)) {
            Storage::disk('public')->delete($kuliner->link_foto);
        }

        // Hapus Dari database
        $kuliner->delete();

        return redirect()->route('admin.index')->with('success', 'Data berhasil dihapus!');
    }
}