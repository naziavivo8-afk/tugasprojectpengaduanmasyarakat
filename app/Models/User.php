<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'nik', 'jeniskelamin', 'alamat', 'role', 'notelepon'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ([
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ]);
    }
        // Relasi ke table Pengaduan
        public function pengaduan()
        {
            return $this->hasMany('pengaduan', 'masyarakat_id', 'id');
        }
        //relasi ke tabel tanggapan
        public function tanggapan()
        {
            return $this->hasMany('tanggapan', 'users_id', 'id');
        }
        //Nilai Balik Relasi ke table user
        public function user()
        {
            return $this->belongsTo('users', 'users_id','id');
        }
    
}
