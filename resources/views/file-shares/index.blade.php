@extends('layouts.app')

@section('content')

<div
    class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">

    <h1 class="h3 mb-0">
        ファイル共有一覧
    </h1>

    <a
        href="{{ route('file-shares.create') }}"
        class="btn btn-primary">
        新規登録
    </a>

</div>

@if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif

@if($fileShares->isEmpty())

<div class="alert alert-info">
    データがありません
</div>

@else

<!-- PC表示 -->

<div class="d-none d-md-block">

    <div class="card shadow-sm">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>
                        <th>タイトル</th>
                        <th>PW</th>
                        <th>ファイル数</th>
                        <th>DL回数</th>
                        <th>最終DL</th>
                        <th>期限</th>
                        <th>状態</th>
                        <th>共有</th>
                        <th>操作</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach($fileShares as $share)

                    <tr>

                        <td>
                            {{ $share->title }}
                        </td>

                        <td>

                            @if($share->password)

                            <span class="badge bg-success">
                                有
                            </span>

                            @else

                            <span class="badge bg-secondary">
                                無
                            </span>

                            @endif

                        </td>

                        <td>
                            {{ $share->files->count() }}
                        </td>

                        <td>
                            {{ $share->download_count }}
                        </td>

                        <td>

                            @if($share->latestDownload)

                            {{ $share->latestDownload->downloaded_at->format('Y/m/d H:i') }}

                            @else

                            -

                            @endif

                        </td>

                        <td>
                            {{ $share->expires_at->format('Y/m/d') }}
                        </td>

                        <td>

                            @if($share->expires_at->isPast())

                            <span class="badge bg-danger">
                                期限切れ
                            </span>

                            @else

                            <span class="badge bg-primary">
                                公開中
                            </span>

                            @endif

                        </td>

                        <td>

                            <button
                                class="btn btn-sm btn-outline-secondary"
                                onclick="copyUrl('{{ url('/download/' . $share->uuid) }}')">

                                URLコピー

                            </button>

                        </td>

                        <td class="text-nowrap">

                            <a
                                href="{{ route('file-shares.show', $share) }}"
                                class="btn btn-sm btn-outline-primary">

                                詳細

                            </a>

                            <button
                                type="button"
                                class="btn btn-sm btn-outline-danger"
                                onclick="openDeleteModal('{{ route('file-shares.destroy', $share) }}','{{ e($share->title) }}')">

                                削除

                            </button>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- スマホ表示 -->

<div class="d-md-none">

    @foreach($fileShares as $share)

    <div class="card shadow-sm mb-3">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-start">

                <h5 class="card-title mb-0">
                    {{ $share->title }}
                </h5>

                @if($share->expires_at->isPast())

                <span class="badge bg-danger">
                    期限切れ
                </span>

                @else

                <span class="badge bg-primary">
                    公開中
                </span>

                @endif

            </div>

            <hr>

            <div class="small">

                <div class="mb-1">
                    <strong>ファイル数：</strong>
                    {{ $share->files->count() }}件
                </div>

                <div class="mb-1">
                    <strong>DL回数：</strong>
                    {{ $share->download_count }}回
                </div>

                <div class="mb-1">
                    <strong>有効期限：</strong>
                    {{ $share->expires_at->format('Y/m/d') }}
                </div>

                <div class="mb-1">
                    <strong>パスワード：</strong>

                    @if($share->password)
                    有
                    @else
                    無
                    @endif

                </div>

                <div>

                    <strong>最終DL：</strong>

                    @if($share->latestDownload)

                    {{ $share->latestDownload->downloaded_at->format('Y/m/d H:i') }}

                    @else

                    -

                    @endif

                </div>

            </div>

            <div class="d-grid gap-2 mt-3">

                <button
                    class="btn btn-outline-secondary"
                    onclick="copyUrl('{{ url('/download/' . $share->uuid) }}')">

                    URLコピー

                </button>

                <a
                    href="{{ route('file-shares.show', $share) }}"
                    class="btn btn-primary">

                    詳細

                </a>

                <button
                    type="button"
                    class="btn btn-outline-danger"
                    onclick="openDeleteModal('{{ route('file-shares.destroy', $share) }}','{{ e($share->title) }}')">

                    削除

                </button>

            </div>

        </div>

    </div>

    @endforeach

</div>

@endif

<!-- コピー完了モーダル -->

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
    tabindex="-1"
    aria-hidden="true">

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

                <div
                    class="alert alert-warning mb-0">

                    <strong id="deleteTitle"></strong>

                </div>

                <p class="text-danger mt-3 mb-0">

                    ※ファイル・履歴も削除されます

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
    async function copyUrl(url) {
        try {

            await navigator.clipboard.writeText(url);

        } catch (e) {

            const temp = document.createElement('input');

            temp.value = url;

            document.body.appendChild(temp);

            temp.select();

            document.execCommand('copy');

            document.body.removeChild(temp);
        }

        const modal = new bootstrap.Modal(
            document.getElementById('copyModal')
        );

        modal.show();
    }
</script>
<script>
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