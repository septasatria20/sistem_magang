<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lowongan extends Model
{
    use HasFactory;

    protected $table = 'lowongan';
    protected $fillable = [
        'dept_id',
        'posisi',
        'quota',
        'deskripsi',
        'user_create',
        'user_update'
    ];

    public function department()
    {
        return $this->belongsTo(Department::class, 'dept_id');
    }

    public function pendaftars()
    {
        return $this->hasMany(Pendaftar::class, 'id_lowongan');
    }
}
