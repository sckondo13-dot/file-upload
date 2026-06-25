<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\FileShare;
use Illuminate\Support\Facades\Storage;

#[Signature('delete:expired-shares')]
#[Description('期限切れファイル共有を削除')]
class DeleteExpiredShares extends Command
{
    public function handle()
    {
        $shares = FileShare::with('files')
            ->where(
                'expires_at',
                '<',
                now()->subDays(7)
            )
            ->get();

        foreach ($shares as $share) {

            foreach ($share->files as $file) {

                if (
                    $file->file_path &&
                    Storage::disk('local')->exists(
                        $file->file_path
                    )
                ) {

                    Storage::disk('local')->delete(
                        $file->file_path
                    );
                }
            }

            $share->delete();
        }

        $this->info(
            $shares->count() . '件削除しました'
        );

        return self::SUCCESS;
    }
}
