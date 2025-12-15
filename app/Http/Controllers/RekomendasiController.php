<?php

namespace App\Http\Controllers;

use App\Models\Kuliner;
use Illuminate\Http\Request;

class RekomendasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.rekomendasi', [
            'title' => 'Rekomendasi Kuliner Solo'
        ]);
    }

    // Fungsi untuk menampilkan Rekomendasi kuliner 
    public function rekomendasi(Request $request)
    {
        // Ambil input dari form pencarian
        $namaInput = $request->input('nama', ''); // Nama Kuliner (default: string kosong)
        $ratingInput = $request->input('rating', null); // Nilai rating minimal (opsional)
        $harga_min = $request->input('harga_min', null); // Harga minimal (opsional)
        $harga_max = $request->input('harga_max', null); // Harga maksimal (opsional)

        // Query awal : cari berdasarkan nama (menggunakan LIKE)
        $query = Kuliner::where('nama', 'like', "%$namaInput%");

        // Jika pengguna meberi filter rating, tambahkan ke query
        if (!is_null($ratingInput)) {
            $query->where('rating', '>=', $ratingInput);
        }

        // Jika pengguna memberi filter harga minimal, tambahkan ke query
        if (!is_null($harga_min)) {
            $query->where('harga_min', '>=', $harga_min);
        }

        // Jika pengguna memberi filter harga maksimal, tambahkan ke query
        if (!is_null($harga_max)) {
            $query->where('harga_max', '<=', $harga_max);
        }

        // Jalankan query dan ambil hasilnya
        $kuliners = $query->get();

        // Jika tidak ada hasil, langsung tampilkan halaman dengan input pencarian
        if ($kuliners->isEmpty()) {
            return view('pages.rekomendasi', [
                'title' => 'Rekomendasi Kuliner Solo',
                'namaInput' => $namaInput,
                'ratingInput' => $ratingInput,
                'harga_min' => $harga_min,
                'harga_max' => $harga_max
            ]);
        }

        // Normalisasi rating & harga
        // Normalisasi : ambil nilai maksimum dari rating dan harga untuk skala
        $maxRating = $kuliners->max('rating') ?: 1;
        $maxHarga = $kuliners->max('harga_max') ?: 1; // harga

        $tfidfVectors = []; // Menyimpan  Skor akhir setiap kuliner

        // Hitung vektor TF-IDF untuk input pengguna (berdasarkan nama)
        $inputVector = $this->computeTFIDF($namaInput, $kuliners->pluck('nama')->toArray());

        // Loop setiap data kuliner yang ditemukan
        foreach ($kuliners as $kuliner) {
            // Hitung vektor TF-IDF dari nama kuliner
            $kulinerVector = $this->computeTFIDF($kuliner->nama, $kuliners->pluck('nama')->toArray());
            // Hitung kemiripan nama antara input dan kuliner dengan cosine similarity
            $similarity = $this->cosineSimilarity($inputVector, $kulinerVector);

            // Normalisasi rating & harga jika tersedia, jika tidak, beri nilai default
            // Normalisasi rating : nilai rating kuliner dibanding maksimum
            $normalizedRating = !is_null($ratingInput) ? ($kuliner->rating / $maxRating) : 0;
            // Normalisasi harga : semakin rendah harga, skor lebih tinggi
            $normalizedHarga = (!is_null($harga_min) && !is_null($harga_max))
                ? ($maxHarga - $kuliner->harga_max) / ($maxHarga - $harga_min) // harga_max(harga)
                : 0;

            // Bobot fitur (bisa disesuaikan)
            $wNama = 0.1; // Bobot untuk kemiripan nama
            $wRating = 0.5; // Bobot untuk rating
            $wHarga = 0.4; // Bobot untuk harga

            // Jika pengguna hanya mengisi nama saja, maka bobot penuh pada similarity nama
            if (is_null($ratingInput) && is_null($harga_min) && is_null($harga_max)) {
                $wNama = 1.0; // Jika hanya nama yang dicari, fokuskan pada similarity
                $wRating = 0;
                $wHarga = 0;
            }

            // Hitung skor akhir kuliner berdasarkan Bobot
            $finalScore = ($similarity * $wNama) + ($normalizedRating * $wRating) + ($normalizedHarga * $wHarga);

            // simpan hasilnya ke dalam array
            $tfidfVectors[] = [
                'kuliner' => $kuliner,
                'score' => $finalScore
            ];
        }

        // Urutkan hasil berdasarkan skor tertinggi
        usort($tfidfVectors, fn($a, $b) => $b['score'] <=> $a['score']);

        // Ambil hanya rekomendasi dengan score > 0
        $rekomendasi = array_filter($tfidfVectors, fn($item) => $item['score'] > 0);

        // Tampilkan hasil ke View
        return view('pages.rekomendasi', [
            'title' => 'Rekomendasi Kuliner Solo',
            'rekomendasi' => $rekomendasi, // Berisi data lengkap dengan skor
            'namaInput' => $namaInput,
            'ratingInput' => $ratingInput,
            'harga_min' => $harga_min,
            'harga_max' => $harga_max
        ]);
    }

    // Fungsi untuk menghitung TF-IDF dari sebuah teks terhadap kumpulan dokumen
    private function computeTFIDF($text, $documents)
    {
        // Mengubah teks menjadi array kata (lowercase), lalu menghitung frekuensi setiap kata
        $terms = array_count_values(str_word_count(strtolower($text), 1));
        // Menghitung  total jumlah dokumen
        $totalDocs = count($documents);
        // Menyiapkan array kosong untuk menyimpan nilai TF-IDF
        $tfidf = [];

        // Melakukan iterasi untuk setiap kata unik dalam teks
        foreach ($terms as $term => $count) {
            // Mengitung Term Frequency (TF) : frekuensi kata / jumlah total kata unik
            $tf = $count / max(1, count($terms)); // Term Frequency
            // Menghitung Document Frequency (DF) : jumlah dokumen yang mengandung kata tersebut
            $df = count(array_filter($documents, fn($doc) => stripos($doc, $term) !== false)); // Document Frequency

            // Mengitung Inverse Document Frequency (IDF) dengan formula : log((N+1) / (DF+1)) + 1
            // N adalah total dokumen, DF adalah jumlah dokumen yang mengandung kata tersebut
            // Ditambahkan +1 agar tidak terjadi pembagian dengan nol dan membuat IDF lebih stabil
            $idf = log(($totalDocs + 1) / ($df + 1)) + 1; // Inverse Document Frequency

            // Menghitung TF-IDF untuk kata tersebut
            $tfidf[$term] = $tf * $idf;
        }

        // Mengembalikan array berisi nilai TF-IDF untuk setiap kata
        return $tfidf;
    }

    // Fungsi Cosine Similarity antara dua vektor TF-IDF
    private function cosineSimilarity($vec1, $vec2)
    {
        // Menghitung dot product (perkalian skalar) antara dua vektor
        // Menggabungkan semua key dari vec1 dan vec2, lalu kalikan nilai dari masing-masing key
        // Jika key tidak ada di salah satu vektor, dianggap 0
        $dotProduct = array_sum(array_map(fn($key) => ($vec1[$key] ?? 0) * ($vec2[$key] ?? 0), array_keys($vec1 + $vec2))); // Gabungan semua key dari kedua vektor
        // Menghitung magnitudo dari vektor 1
        // √(x1² + x2² + x3² + ...)
        $magnitudeVec1 = sqrt(array_sum(array_map(fn($val) => $val * $val, $vec1)));
        // Menghitung magnitudo dari vektor 2
        $magnitudeVec2 = sqrt(array_sum(array_map(fn($val) => $val * $val, $vec2)));

        // Jika salah satu magnitudo bernilai nol (vektor kosong), maka similarity = 0
        if ($magnitudeVec1 == 0 || $magnitudeVec2 == 0) {
            return 0;
        }

        // Mengembalikan nilai cosine similarity
        // Rumus: (A · B) / (||A|| * ||B||)
        return $dotProduct / ($magnitudeVec1 * $magnitudeVec2);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
