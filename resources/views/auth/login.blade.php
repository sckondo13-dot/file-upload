@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-5">

        <div class="card shadow-sm">

            <div class="card-header text-center">
                <h4 class="mb-0">ログイン</h4>
            </div>

            <div class="card-body">

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- ユーザー名 -->
                    <div class="mb-3">
                        <label class="form-label">ユーザー名</label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name') }}"
                            required
                            autofocus>

                        @error('name')
                        <div class="text-danger small">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- パスワード -->
                    <div class="mb-3">
                        <label class="form-label">パスワード</label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            required>

                        @error('password')
                        <div class="text-danger small">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- ログイン保持 -->
                    <div class="form-check mb-3">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="remember"
                            id="remember">

                        <label class="form-check-label" for="remember">
                            ログイン状態を保持
                        </label>
                    </div>

                    <button class="btn btn-primary w-100">
                        ログイン
                    </button>

                </form>

            </div>

        </div>

    </div>
</div>

@endsection