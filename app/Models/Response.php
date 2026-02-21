<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Aspirasi;
use App\Models\User;

class Response extends Model
{
    protected $table = 'responses';
    protected $fillable = [
        'user_id', 
        'aspirasi_id', 
        'message'
        ];

        public function aspirasi(){
        return $this->belongsTo(Aspirasi::class);
    }

        public function user() {
            return $this->belongsTo(User::class);
        }
}
