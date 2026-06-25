<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FileShare;
use Illuminate\Support\Str;
use App\Http\Requests\FileShareStoreRequest;
use App\Models\ShareFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FileShareController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $fileShares = FileShare::with([
            'files',
            'latestDownload'
        ])
            ->when(
                $request->filled('keyword'),
                fn($query) =>
                $query->where(
                    'title',
                    'like',
                    '%' . $request->keyword . '%'
                )
            )
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view(
            'file-shares.index',
            compact('fileShares')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('file-shares.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FileShareStoreRequest $request)
    {
        DB::transaction(function () use ($request) {

            $fileShare = FileShare::create([
                'user_id' => $request->user()->id,
                'uuid' => Str::uuid(),
                'title' => $request->title,
                'password' => $request->password
                    ? bcrypt($request->password)
                    : null,
                'expires_at' => now()->copy()->addDays(
                    (int)$request->expire_days
                ),
            ]);

            foreach ($request->file('files') as $file) {

                $storedName =
                    Str::uuid() . '.' .
                    $file->getClientOriginalExtension();

                $path = $file->storeAs(
                    'uploads',
                    $storedName,
                    'local'
                );

                ShareFile::create([
                    'file_share_id' => $fileShare->id,
                    'original_name' => $file->getClientOriginalName(),
                    'stored_name' => $storedName,
                    'file_path' => $path,
                    'file_size' => $file->getSize(),
                    'mime_type' => $file->getMimeType(),
                ]);
            }
        });

        return redirect()
            ->route('file-shares.index')
            ->with('success', '登録しました');
    }

    /**
     * Display the specified resource.
     */
    public function show(FileShare $fileShare)
    {
        $fileShare->load([
            'files',
            'downloadLogs',
        ]);

        return view(
            'file-shares.show',
            compact('fileShare')
        );
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FileShare $fileShare)
    {
        return view(
            'file-shares.edit',
            compact('fileShare')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,FileShare $fileShare)
    {

        $request->validate([
            'title' => [
                'required',
                'max:255'
            ],
            'password' => [
                'nullable',
                'string',
                'min:4'
            ]
        ]);

        $fileShare->title = $request->title;

        if ($request->filled('password')) {

            $fileShare->password = bcrypt(
                $request->password
            );
        } elseif (
            $request->boolean(
                'remove_password'
            )
        ) {

            $fileShare->password = null;
        }

        $fileShare->save();

        return redirect()
            ->route(
                'file-shares.show',
                $fileShare
            )
            ->with(
                'success',
                '更新しました'
            );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FileShare $fileShare)
    {
        if (
            $fileShare->user_id
            !== auth()->id()
        ) {
            abort(403);
        }
        foreach ($fileShare->files as $file) {

            if (
                $file->file_path
                &&
                Storage::disk('local')->exists(
                    $file->file_path
                )
            ) {

                Storage::disk('local')->delete(
                    $file->file_path
                );
            }
        }

        $fileShare->delete();

        return redirect()
            ->route('file-shares.index')
            ->with(
                'success',
                'ファイル共有を削除しました'
            );
    }
}
