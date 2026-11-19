<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Bahan;
use App\Models\Menu;
use App\Models\Resep;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    // Halaman menu & resep
    public function index(Request $request)
    {
        $kata = trim((string) $request->query('q', ''));
        $filter = in_array($request->query('filter'), ['aktif', 'nonaktif'], true)
            ? $request->query('filter')
            : 'semua';

        $daftar = Menu::with('resep.bahan')
            ->when($kata !== '', fn ($q) => $q->where('nama', 'like', "%{$kata}%"))
            ->when($filter === 'aktif', fn ($q) => $q->where('aktif', true))
            ->when($filter === 'nonaktif', fn ($q) => $q->where('aktif', false))
            ->orderBy('nama')
            ->get();

        // Menu terpilih: dari ?menu=ID, bila tidak ada pakai baris pertama
        $dipilih = null;
        if ($request->filled('menu')) {
            $dipilih = Menu::with('resep.bahan')->find((int) $request->query('menu'));
        }
        $dipilih ??= $daftar->first();

        // Bahan yang belum ada di resep menu terpilih (untuk dropdown Tambah Bahan)
        $bahanTersedia = $dipilih
            ? Bahan::whereNotIn('id_bahan', $dipilih->resep->pluck('id_bahan'))->orderBy('nama')->get()
            : collect();

        return view('manajer.menu.index', compact('daftar', 'dipilih', 'bahanTersedia', 'kata', 'filter'));

    }

    // Tambah menu baru (resep diisi sesudahnya)
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_baru'       => ['required', 'string', 'max:100', Rule::unique('menu', 'nama')],
            'kategori_baru'   => ['required', Rule::in(Menu::KATEGORI)],
            'harga_jual_baru' => ['required', 'numeric', 'min:0', 'max:99999999'],
        ], [
            'nama_baru.required'       => 'Nama menu wajib diisi.',
            'nama_baru.unique'         => 'Nama menu sudah ada.',
            'kategori_baru.required'   => 'Kategori wajib dipilih.',
            'kategori_baru.in'         => 'Kategori tidak valid.',
            'harga_jual_baru.required' => 'Harga jual wajib diisi.',
            'harga_jual_baru.min'      => 'Harga jual tidak boleh negatif.',
        ]);

        $menu = Menu::create([
            'nama'      => trim($data['nama_baru']),
            'kategori'  => $data['kategori_baru'],
            'hargaJual' => $data['harga_jual_baru'],
            'aktif'     => true,
        ]);

        return redirect()->route('manajer.menu.index', ['menu' => $menu->id_menu])
            ->with('berhasil', 'Menu ditambahkan. Silakan isi resepnya.');
    }

    // Simpan perubahan nama, harga jual, dan status aktif
    // (pesanan lama tetap memakai harga snapshot; menu tidak dihapus, hanya dinonaktifkan)
    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'nama'      => ['required', 'string', 'max:100', Rule::unique('menu', 'nama')->ignore($menu->id_menu, 'id_menu')],
            'kategori'  => ['required', Rule::in(Menu::KATEGORI)],
            'hargaJual' => ['required', 'numeric', 'min:0', 'max:99999999'],
        ], [
            'nama.required'      => 'Nama menu wajib diisi.',
            'nama.unique'        => 'Nama menu sudah ada.',
            'kategori.required'  => 'Kategori wajib dipilih.',
            'kategori.in'        => 'Kategori tidak valid.',
            'hargaJual.required' => 'Harga jual wajib diisi.',
            'hargaJual.min'      => 'Harga jual tidak boleh negatif.',
        ]);

        $menu->update([
            'nama'      => trim($data['nama']),
            'kategori'  => $data['kategori'],
            'hargaJual' => $data['hargaJual'],
            'aktif'     => $request->boolean('aktif'),   // switch mati = tidak terkirim = false
        ]);

        return back()->with('berhasil', 'Perubahan menu disimpan.');
    }

    // Tambah bahan ke resep, atau ubah takarannya bila bahan sudah ada di resep
    public function simpanResep(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'id_bahan' => ['required', 'integer', Rule::exists('bahan', 'id_bahan')],
            'takaran'  => ['required', 'numeric', 'gt:0'],
        ], [
            'id_bahan.required' => 'Pilih bahan terlebih dahulu.',
            'takaran.required'  => 'Takaran wajib diisi.',
            'takaran.numeric'   => 'Takaran harus berupa angka.',
            'takaran.gt'        => 'Takaran harus lebih dari 0.',
        ]);

        // Tabel resep berkunci gabungan, jadi memakai query langsung (bukan ->save() pada model)
        $baris = Resep::where('id_menu', $menu->id_menu)->where('id_bahan', $data['id_bahan']);

        if ($baris->exists()) {
            $baris->update(['takaran' => $data['takaran']]);
            $pesan = 'Takaran diperbarui.';
        } else {
            Resep::create([
                'id_menu'  => $menu->id_menu,
                'id_bahan' => $data['id_bahan'],
                'takaran'  => $data['takaran'],
            ]);
            $pesan = 'Bahan ditambahkan ke resep.';
        }

        return back()->with('berhasil', $pesan);
    }

    // Hapus satu bahan dari resep (bukan menghapus menu atau bahannya)
    public function hapusResep(Menu $menu, Bahan $bahan)
    {
        Resep::where('id_menu', $menu->id_menu)->where('id_bahan', $bahan->id_bahan)->delete();

        return back()->with('berhasil', "{$bahan->nama} dihapus dari resep.");
    }
}