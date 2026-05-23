<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classification extends Model
{
    protected $fillable = [
        'image_id',
        'kelas',
        'prob_fresh',
        'tingkat_kesegaran'
    ];

    public function image()
    {
        return $this->belongsTo(Image::class);
    }
}
