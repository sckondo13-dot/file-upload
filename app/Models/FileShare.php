<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileShare extends Model
{
    protected $fillable = [
        'user_id',
        'uuid',
        'title',
        'password',
        'expires_at',
    ];
    protected $casts = [
        'expires_at' => 'datetime',
    ];

    public function files()
    {
        return $this->hasMany(ShareFile::class);
    }

    public function downloadLogs()
    {
        return $this->hasMany(
            DownloadLog::class
        )->latest('downloaded_at');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function latestDownload()
    {
        return $this->hasOne(DownloadLog::class)
            ->latestOfMany('downloaded_at');
    }
}
