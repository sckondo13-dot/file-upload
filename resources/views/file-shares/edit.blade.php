@extends('layouts.app')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-6">

        <div class="card shadow-sm">

            <div class="card-header">

                <h1 class="h4 mb-0">
                    ファイル共有編集
                </h1>

            </div>

            <div class="card-body">

                @if(session('success'))

                <div class="alert alert-success">
                    {{ session('success') }}
                </div>

                @endif

                <form
                    method="POST"
                    action="{{ route('file-shares.update', $fileShare) }}">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label class="form-label">
                            タイトル
                        </label>

                        <input
                            type="text"
                            name="title"
                            class="form-control"
                            value="{{ old('title', $fileShare->title) }}"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            新しいパスワード
                        </label>

                        <input
                            type="text"
                            name="password"
                            class="form-control">

                        <div class="form-text">
                            空欄なら変更しません
                        </div>

                    </div>

                    @if($fileShare->password)

                    <div class="mb-3">

                        <div class="form-check">

                            <input
                                type="checkbox"
                                class="form-check-input"
                                id="remove_password"
                                name="remove_password"
                                value="1">

                            <label
                                class="form-check-label"
                                for="remove_password">

                                パスワードを解除する

                            </label>

                        </div>

                    </div>

                    @endif

                    <div class="d-flex gap-2">

                        <button
                            type="submit"
                            class="btn btn-primary">

                            保存

                        </button>

                        <a
                            href="{{ route('file-shares.show', $fileShare) }}"
                            class="btn btn-secondary">

                            戻る

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection