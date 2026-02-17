<?php

namespace App\Http\Controllers;

use App\Models\Postingan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostinganController extends Controller
{
    /**
     * Tampilkan form tambah postingan
     */
    public function tampilFormTambah()
    {
        return view('postingan.tambah');
    }

    /**
     * Simpan postingan baru ke database
     */
    public function simpanPostingan(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'judul.required' => 'Judul postingan wajib diisi.',
            'judul.max' => 'Judul maksimal 255 karakter.',
            'isi.required' => 'Isi postingan wajib diisi.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, atau PNG.',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $pathGambar = null;

        if ($request->hasFile('gambar')) {
            $pathGambar = $request->file('gambar')->store('postingan', 'public');
        }

        Postingan::create([
            'user_id' => Auth::id(),
            'judul' => $request->judul,
            'isi' => $request->isi,
            'gambar' => $pathGambar,
        ]);

        return redirect('/beranda')->with('sukses', 'Postingan berhasil ditambahkan!');
    }

    /**
     * Tampilkan form edit postingan
     */
    public function tampilFormEdit(string $id)
    {
        $postingan = Postingan::findOrFail($id);

        // Hanya pemilik atau admin yang bisa edit
        if (Auth::id() !== $postingan->user_id && Auth::user()->role !== 'admin') {
            return redirect('/beranda')->with('gagal', 'Anda tidak memiliki akses untuk mengedit postingan ini.');
        }

        return view('postingan.edit', compact('postingan'));
    }

    /**
     * Update postingan yang sudah ada
     */
    public function updatePostingan(Request $request, string $id)
    {
        $postingan = Postingan::findOrFail($id);

        // Hanya pemilik atau admin yang bisa update
        if (Auth::id() !== $postingan->user_id && Auth::user()->role !== 'admin') {
            return redirect('/beranda')->with('gagal', 'Anda tidak memiliki akses untuk mengedit postingan ini.');
        }

        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'judul.required' => 'Judul postingan wajib diisi.',
            'judul.max' => 'Judul maksimal 255 karakter.',
            'isi.required' => 'Isi postingan wajib diisi.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, atau PNG.',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        // Upload gambar baru jika ada
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($postingan->gambar) {
                Storage::disk('public')->delete($postingan->gambar);
            }
            $postingan->gambar = $request->file('gambar')->store('postingan', 'public');
        }

        // Hapus gambar jika user memilih untuk menghapus
        if ($request->has('hapus_gambar') && $request->hapus_gambar == '1') {
            if ($postingan->gambar) {
                Storage::disk('public')->delete($postingan->gambar);
                $postingan->gambar = null;
            }
        }

        $postingan->judul = $request->judul;
        $postingan->isi = $request->isi;
        $postingan->save();

        return redirect('/beranda')->with('sukses', 'Postingan berhasil diperbarui!');
    }

    /**
     * Hapus postingan dari database
     */
    public function hapusPostingan(string $id)
    {
        $postingan = Postingan::findOrFail($id);

        // Hanya pemilik atau admin yang bisa hapus
        if (Auth::id() !== $postingan->user_id && Auth::user()->role !== 'admin') {
            return redirect('/beranda')->with('gagal', 'Anda tidak memiliki akses untuk menghapus postingan ini.');
        }

        // Hapus gambar jika ada
        if ($postingan->gambar) {
            Storage::disk('public')->delete($postingan->gambar);
        }

        $postingan->delete();

        return redirect('/beranda')->with('sukses', 'Postingan berhasil dihapus!');
    }
}