@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header">
                <h1 class="h4 mb-0">
                    ファイル共有登録
                </h1>
            </div>

            <div class="card-body">

                <form
                    action="{{ route('file-shares.store') }}"
                    method="POST"
                    enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">
                            タイトル
                        </label>

                        <input
                            type="text"
                            name="title"
                            class="form-control"
                            value="{{ old('title') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            有効期限
                        </label>

                        <select
                            name="expire_days"
                            class="form-select">
                            <option
                                value="5"
                                {{ old('expire_days', '5') == '5' ? 'selected' : '' }}>
                                5日後
                            </option>

                            <option
                                value="7"
                                {{ old('expire_days') == '7' ? 'selected' : '' }}>
                                7日後
                            </option>
                        </select>
                        <div class="form-text">
                            ファイルは保存期間経過後に自動削除されます。
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            パスワード（任意）
                        </label>

                        <input
                            type="text"
                            name="password"
                            class="form-control"
                            value="{{ old('password') }}">
                        <div class="form-text">
                            未入力の場合は
                            誰でもダウンロードできます。
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            ファイル
                        </label>

                        <input
                            type="file"
                            name="files[]"
                            class="form-control"
                            multiple>
                    </div>

                    <div class="text-end">
                        <button
                            type="submit"
                            class="btn btn-primary">
                            登録する
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection