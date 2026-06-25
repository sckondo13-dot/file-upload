<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DownloadLog extends Model
{
    protected $fillable = [
        'file_share_id',
        'ip_address',
        'user_agent',
        'authenticated',
        'downloaded_at',
    ];
    
    protected $casts = [
        'downloaded_at' => 'datetime',
    ];

    public function fileShare()
    {
        return $this->belongsTo(FileShare::class);
    }
}
