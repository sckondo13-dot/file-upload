@extends('layouts.app')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-5">

        <div class="card shadow-sm">

            <div class="card-header">
                <h1 class="h4 mb-0">
                    パスワード認証
                </h1>
            </div>

            <div class="card-body">

                <p>
                    このファイルは
                    パスワード保護されています。
                </p>

                @error('password')
                <div class="alert alert-danger">
                    {{ $message }}
                </div>
                @enderror

                <form
                    method="POST"
                    action="{{ route('download.password', $fileShare->uuid) }}">
                    @csrf

                    <div class="mb-3">

                        <label class="form-label">
                            パスワード
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control">

                    </div>

                    <button
                        class="btn btn-primary w-100">
                        認証する
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection