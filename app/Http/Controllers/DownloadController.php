<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FileShare;
use ZipArchive;
use Illuminate\Support\Facades\Storage;
use App\Models\DownloadLog;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class DownloadController extends Controller
{
    public function show(string $uuid)
    {
        $fileShare = FileShare::with('files')
            ->where('uuid', $uuid)
            ->firstOrFail();

        if ($fileShare->expires_at->isPast()) {

            return view('download.expired');
        }

        if (
            $fileShare->password
            &&
            !session(
                'download_access_' . $fileShare->id
            )
        ) {

            return view(
                'download.password',
                compact('fileShare')
            );
        }

        return view(
            'download.show',
            compact('fileShare')
        );
    }


    public function downloadZip(string $uuid)
    {
        $fileShare = FileShare::with('files')
            ->where('uuid', $uuid)
            ->firstOrFail();

        // パスワード認証チェック
        if (
            $fileShare->password
            &&
            !session('download_access_' . $fileShare->id)
        ) {
            return redirect()->route(
                'download.show',
                $fileShare->uuid
            );
        }

        // 有効期限チェック
        if ($fileShare->expires_at->isPast()) {
            abort(404, '有効期限切れです');
        }

        // ファイルが存在するか
        if ($fileShare->files->isEmpty()) {
            abort(404, 'ファイルが存在しません');
        }

        // 一時保存フォルダ
        $tempDir = storage_path('app/temp');

        if (!File::exists($tempDir)) {
            File::makeDirectory(
                $tempDir,
                0755,
                true
            );
        }

        $zipName = 'share_' . $fileShare->uuid . '.zip';

        $zipPath = $tempDir . DIRECTORY_SEPARATOR . $zipName;

        // 同名ZIPが残っていたら削除
        if (file_exists($zipPath)) {
            unlink($zipPath);
        }

        $zip = new ZipArchive();

        $result = $zip->open(
            $zipPath,
            ZipArchive::CREATE | ZipArchive::OVERWRITE
        );

        if ($result !== true) {

            abort(
                500,
                'ZIPファイルを作成できませんでした。Code: ' . $result
            );
        }

        $addedCount = 0;

        foreach ($fileShare->files as $file) {

            $fullPath = Storage::disk('local')
                ->path($file->file_path);

            if (
                file_exists($fullPath)
                &&
                is_file($fullPath)
            ) {

                $zip->addFile(
                    $fullPath,
                    $file->original_name
                );

                $addedCount++;
            }
        }

        $zip->close();

        // ZIPにファイルが追加されていない
        if ($addedCount === 0) {

            if (file_exists($zipPath)) {
                unlink($zipPath);
            }

            abort(
                404,
                'ダウンロード可能なファイルが見つかりません'
            );
        }

        // ZIP自体が作られていない
        if (!file_exists($zipPath)) {

            abort(
                500,
                'ZIPファイルの生成に失敗しました'
            );
        }

        // ダウンロード回数
        $fileShare->increment('download_count');

        // ダウンロードログ
        DownloadLog::create([
            'file_share_id' => $fileShare->id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'authenticated' => session(
                'download_access_' . $fileShare->id
            ) ? true : false,
            'downloaded_at' => now(),
        ]);

        return response()->download(
            $zipPath,
            $zipName
        )->deleteFileAfterSend(true);
    }

    public function password(Request $request, string $uuid)
    {
        $fileShare = FileShare::where(
            'uuid',
            $uuid
        )->firstOrFail();

        $request->validate([
            'password' => ['required'],
        ]);

        if (
            !Hash::check(
                $request->password,
                $fileShare->password
            )
        ) {

            return back()
                ->withErrors([
                    'password' =>
                    'パスワードが違います。'
                ]);
        }

        session([
            'download_access_' . $fileShare->id
            => true
        ]);

        return redirect()->route(
            'download.show',
            $fileShare->uuid
        );
    }
}
