@extends('layouts.app')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-8">

        <div class="card shadow-sm">

            <div class="card-header">
                <h1 class="h4 mb-0">
                    {{ $fileShare->title }}
                </h1>
            </div>

            <div class="card-body">

                <div class="mb-3">

                    <strong>
                        有効期限
                    </strong>

                    <br>

                    {{ $fileShare->expires_at->format('Y/m/d') }}

                </div>

                <div class="mb-4">

                    <strong>
                        登録ファイル
                    </strong>

                </div>

                <ul class="list-group mb-4">

                    @foreach($fileShare->files as $file)

                    <li class="list-group-item">

                        {{ $file->original_name }}

                    </li>

                    @endforeach

                </ul>

                <div class="text-center">

                    <a
                        href="{{ route('download.zip', $fileShare->uuid) }}"
                        class="btn btn-primary btn-lg">
                        <i class="bi bi-download"></i>
                        一括ダウンロード
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection