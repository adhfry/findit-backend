<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ItemController extends Controller
{
    use ApiResponse;

    // Menampilkan semua barang & Fitur Pencarian Real-time! 🔍
    public function index(Request $request)
    {
        $query = Item::with('user')->orderBy('created_at', 'desc');

        // Jika ada pencarian dari jQuery
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nama_barang', 'LIKE', "%{$search}%")
                ->orWhere('deskripsi', 'LIKE', "%{$search}%")
                ->orWhere('lokasi', 'LIKE', "%{$search}%");
        }

        // Filter berdasarkan Tipe (kehilangan/ditemukan) jika ada
        if ($request->has('tipe') && $request->tipe != '') {
            $query->where('tipe', $request->tipe);
        }

        $items = $query->get();

        // Siapkan link foto yang lengkap
        foreach ($items as $item) {
            $item->foto_url = $item->foto ? url('storage/' . $item->foto) : null;
        }

        return $this->sendResponse($items, 'Data barang berhasil diambil 🎀');
    }

    // Melaporkan barang hilang / temuan baru 📝
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tipe'        => 'required|in:kehilangan,ditemukan',
            'nama_barang' => 'required|string',
            'deskripsi'   => 'required|string',
            'lokasi'      => 'required|string',
            'tanggal'     => 'required|date',
            'foto'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Lengkapi datanya dulu ya! 🥺', 422, $validator->errors());
        }

        $fotoPath = $request->hasFile('foto') ? $request->file('foto')->store('items', 'public') : null;

        $item = Item::create([
            'user_id'     => $request->user()->id,
            'tipe'        => $request->tipe,
            'nama_barang' => $request->nama_barang,
            'deskripsi'   => $request->deskripsi,
            'lokasi'      => $request->lokasi,
            'tanggal'     => $request->tanggal,
            'foto'        => $fotoPath,
            'status'      => 'mencari',
        ]);

        return $this->sendResponse($item, 'Laporan berhasil dibuat. Semoga cepat ketemu! ✨', 201);
    }

    // Mengubah status barang menjadi 'Selesai' (Sudah Ketemu / Dikembalikan) ✅
    public function updateStatus(Request $request, $id)
    {
        $item = Item::find($id);
        if (! $item) {
            return $this->sendError('Barang tidak ditemukan 🥺', 404);
        }

        // Hanya Admin atau si pelapor yang bisa mengubah status
        if ($request->user()->role !== 'admin' && $request->user()->id !== $item->user_id) {
            return $this->sendError('Kamu tidak berhak mengubah laporan ini 🛑', 403);
        }

        $item->status = 'selesai';
        $item->save();

        return $this->sendResponse($item, 'Syukurlah! Status barang berhasil diubah menjadi Selesai 🌸');
    }

    // Admin bisa menghapus data
    public function destroy(Request $request, $id)
    {
        if ($request->user()->role !== 'admin') {
            return $this->sendError('Hanya Admin yang boleh menghapus 🛑', 403);
        }

        $item = Item::find($id);
        if (! $item) {
            return $this->sendError('Data tidak ditemukan', 404);
        }

        if ($item->foto) {
            Storage::disk('public')->delete($item->foto);
        }

        $item->delete();

        return $this->sendResponse(null, 'Data berhasil dihapus dari sistem! ✨');
    }
}
