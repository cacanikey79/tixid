<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    use SoftDeletes;

    protected $fillable=['cinema_id','movie_id','hours','price'];

    public function cinema()
    {
        // memanggil table yg memegang FK gunakan ini cinema tidak pake s karna dia memegang one
        return $this->belongsto(Cinema::class);
    }
    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }
    protected function casts(): array{
        return [
            'hours'=>'array'
        ];
    }
}
