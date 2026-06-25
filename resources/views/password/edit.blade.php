@extends('layouts.app')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-6">

        <div class="card shadow-sm">

            <div class="card-header">
                パスワード変更
            </div>

            <div class="card-body">

                <form
                    method="POST"
                    action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label class="form-label">
                            現在のパスワード
                        </label>

                        <input
                            type="password"
                            name="current_password"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            新しいパスワード
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            新しいパスワード（確認）
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            required>

                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary">
                        変更する
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection