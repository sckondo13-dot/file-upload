<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShareFile extends Model
{
    protected $fillable = [
        'file_share_id',
        'original_name',
        'stored_name',
        'file_path',
        'file_size',
        'mime_type',
    ];
    public function fileShare()
    {
        return $this->belongsTo(FileShare::class);
    }
}
