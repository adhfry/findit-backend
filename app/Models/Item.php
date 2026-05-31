<?php
namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tipe',
        'nama_barang',
        'deskripsi',
        'lokasi',
        'tanggal',
        'foto',
        'status',
    ];

    // Relasi: Barang ini dilaporkan oleh siapa?
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
