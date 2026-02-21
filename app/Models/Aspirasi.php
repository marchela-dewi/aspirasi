<?php

namespace App\Models;

use App\Models\Response;
use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    protected $table = 'aspirasi';
    protected $fillable = [
        'user_id',
        'kategori_id', 
        'title', 
        'description', 
        'photo', 
        'status'
        ];

        public function user() {
            return $this->belongsTo(User::class);
        }

        public function kategori() {
            return $this->belongsTo(Kategori::class);
        }

        public function responses() {
            return $this->hasMany(Response::class);
        }
}
