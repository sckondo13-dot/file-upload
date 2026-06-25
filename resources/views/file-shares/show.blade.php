@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-xl-10 col-lg-11 mx-auto">

        <div class="card shadow-sm">

            <div class="card-header d-flex justify-content-between align-items-center">

                <div class="d-flex align-items-center gap-2">

                    @if($fileShare->expires_at->isPast())

                    <span class="badge bg-danger">
                        期限切れ
                    </span>

                    @else

                    <span class="badge bg-success">
                        公開中
                    </span>

                    @endif

                    <button
                        type="button"
                        class="btn btn-danger btn-sm"
                        onclick="openDeleteModal('{{ route('file-shares.destroy', $fileShare) }}','{{ e($fileShare->title) }}')">

                        削除

                    </button>

                    <a
                        href="{{ route('file-shares.edit', $fileShare) }}"
                        class="btn btn-warning btn-sm">

                        編集

                    </a>

                </div>

            </div>

            <div class="card-body">

                {{-- URL --}}
                <div class="mb-4">

                    <label class="form-label fw-bold">
                        共有URL
                    </label>

                    <div class="input-group">

                        <input
                            type="text"
                            class="form-control"
                            id="shareUrl"
                            value="{{ route('download.show', $fileShare->uuid) }}"
                            readonly>

                        <button
                            type="button"
                            class="btn btn-primary"
                            onclick="copyUrl()">

                            <i class="bi bi-copy"></i>
                            URLコピー

                        </button>

                    </div>

                    <div class="mt-2">

                        <a
                            href="{{ route('download.show', $fileShare->uuid) }}"
                            target="_blank"
                            class="btn btn-outline-secondary btn-sm">

                            <i class="bi bi-box-arrow-up-right"></i>
                            公開ページを確認

                        </a>

                    </div>

                </div>

                {{-- 統計カード --}}
                <div class="row g-3 mb-4">

                    <div class="col-md-4">

                        <div class="card bg-light border-0">

                            <div class="card-body text-center">

                                <div class="small text-muted">
                                    有効期限
                                </div>

                                <div class="fw-bold fs-5">
                                    {{ $fileShare->expires_at->format('Y/m/d') }}
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="card bg-light border-0">

                            <div class="card-body text-center">

                                <div class="small text-muted">
                                    ファイル数
                                </div>

                                <div class="fw-bold fs-5">
                                    {{ $fileShare->files->count() }}件
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="card bg-light border-0">

                            <div class="card-body text-center">

                                <div class="small text-muted">
                                    ダウンロード数
                                </div>

                                <div class="fw-bold fs-5">
                                    {{ $fileShare->download_count }}
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- ファイル一覧 --}}
                <h2 class="h5 mb-3">
                    ファイル一覧
                </h2>

                {{-- PC --}}
                <div class="d-none d-md-block">

                    <div class="table-responsive">

                        <table class="table table-striped">

                            <thead>

                                <tr>
                                    <th>ファイル名</th>
                                    <th width="150">サイズ</th>
                                </tr>

                            </thead>

                            <tbody>

                                @foreach($fileShare->files as $file)

                                <tr>

                                    <td>
                                        {{ $file->original_name }}
                                    </td>

                                    <td>
                                        {{ number_format($file->file_size / 1024, 1) }} KB
                                    </td>

                                </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

                {{-- スマホ --}}
                <div class="d-md-none">

                    @foreach($fileShare->files as $file)

                    <div class="card mb-2">

                        <div class="card-body py-2">

                            <div class="fw-bold">
                                {{ $file->original_name }}
                            </div>

                            <div class="text-muted small">
                                {{ number_format($file->file_size / 1024, 1) }} KB
                            </div>

                        </div>

                    </div>

                    @endforeach

                </div>

            </div>

        </div>

        {{-- ダウンロード履歴 --}}
        <div class="card mt-4 shadow-sm">

            <div class="card-header">
                ダウンロード履歴
            </div>

            <div class="card-body">

                {{-- PC --}}
                <div class="d-none d-md-block">

                    <div class="table-responsive">

                        <table class="table table-striped">

                            <thead>

                                <tr>
                                    <th>日時</th>
                                    <th>IPアドレス</th>
                                    <th>ブラウザ</th>
                                    <th>認証</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse($fileShare->downloadLogs as $log)

                                @php

                                $browser = '不明';

                                if (str_contains($log->user_agent, 'Chrome')) {
                                $browser = 'Chrome';
                                } elseif (str_contains($log->user_agent, 'Edg')) {
                                $browser = 'Edge';
                                } elseif (str_contains($log->user_agent, 'Firefox')) {
                                $browser = 'Firefox';
                                } elseif (str_contains($log->user_agent, 'Safari')) {
                                $browser = 'Safari';
                                }

                                @endphp

                                <tr>

                                    <td>
                                        {{ $log->downloaded_at->format('Y/m/d H:i') }}
                                    </td>

                                    <td>
                                        {{ $log->ip_address }}
                                    </td>

                                    <td>
                                        {{ $browser }}
                                    </td>

                                    <td>

                                        @if($log->authenticated)

                                        <span class="badge bg-success">
                                            パスワード認証
                                        </span>

                                        @else

                                        <span class="badge bg-secondary">
                                            認証なし
                                        </span>

                                        @endif

                                    </td>

                                </tr>

                                @empty

                                <tr>

                                    <td
                                        colspan="4"
                                        class="text-center">

                                        ダウンロード履歴はありません

                                    </td>

                                </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

                {{-- スマホ --}}
                <div class="d-md-none">

                    @forelse($fileShare->downloadLogs as $log)

                    @php

                    $browser = '不明';

                    if (str_contains($log->user_agent, 'Chrome')) {
                    $browser = 'Chrome';
                    } elseif (str_contains($log->user_agent, 'Edg')) {
                    $browser = 'Edge';
                    } elseif (str_contains($log->user_agent, 'Firefox')) {
                    $browser = 'Firefox';
                    } elseif (str_contains($log->user_agent, 'Safari')) {
                    $browser = 'Safari';
                    }

                    @endphp

                    <div class="card mb-2">

                        <div class="card-body">

                            <div class="fw-bold">
                                {{ $log->downloaded_at->format('Y/m/d H:i') }}
                            </div>

                            <div class="small text-muted">
                                {{ $log->ip_address }}
                            </div>

                            <div class="mt-2">

                                <span class="badge bg-info">
                                    {{ $browser }}
                                </span>

                                @if($log->authenticated)

                                <span class="badge bg-success">
                                    認証済
                                </span>

                                @else

                                <span class="badge bg-secondary">
                                    認証なし
                                </span>

                                @endif

                            </div>

                        </div>

                    </div>

                    @empty

                    <div class="alert alert-info">
                        ダウンロード履歴はありません
                    </div>

                    @endforelse

                </div>

            </div>

        </div>

    </div>
</div>

{{-- コピー完了モーダル --}}
<div
    class="modal fade"
    id="copyModal"
    tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    完了
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">
                URLをコピーしました。
            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-primary"
                    data-bs-dismiss="modal">

                    OK

                </button>

            </div>

        </div>

    </div>

</div>
<div
    class="modal fade"
    id="deleteModal"
    tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    ファイル共有削除
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <p class="mb-2">
                    以下の共有を削除します。
                </p>

                <div class="alert alert-warning">

                    <strong id="deleteTitle"></strong>

                </div>

                <p class="text-danger mb-0">

                    ※共有URL・アップロードファイル・
                    ダウンロード履歴も削除されます。

                </p>

            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">

                    キャンセル

                </button>

                <form
                    id="deleteForm"
                    method="POST">

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="btn btn-danger">

                        削除する

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>
<script>
    async function copyUrl() {
        const input = document.getElementById('shareUrl');

        try {

            await navigator.clipboard.writeText(
                input.value
            );

        } catch (e) {

            input.select();

            input.setSelectionRange(
                0,
                99999
            );

            document.execCommand('copy');
        }

        const modal = new bootstrap.Modal(
            document.getElementById('copyModal')
        );

        modal.show();
    }

    function openDeleteModal(
        action,
        title
    ) {

        document
            .getElementById(
                'deleteForm'
            )
            .action = action;

        document
            .getElementById(
                'deleteTitle'
            )
            .textContent = title;

        const modal =
            new bootstrap.Modal(
                document.getElementById(
                    'deleteModal'
                )
            );

        modal.show();
    }
</script>

@endsection