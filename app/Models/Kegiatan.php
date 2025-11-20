<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    //
        protected $fillable =[
        'id_siswa',
        'kegiatan',
        'jam_mulai',
        'jam_selesai',
        'catatan_pembimbing',
        'dokumentasi'
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }
    
}
