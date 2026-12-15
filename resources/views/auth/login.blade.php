@extends('layouts.app')

@section('content')
    <div class="row justify-content-center mt-4">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-white text-center">
                    <h4 class="mb-0">Login</h4>
                    <small class="text-muted">Masuk untuk mengelola data kendaraan parkir</small>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" value="{{ old('username') }}" placeholder="Masukkan username" autofocus>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>

                    <div class="alert alert-info mt-3 mb-0 py-2">
                        <small>Akun demo penguji: username <strong>admin</strong>, password <strong>admin123</strong></small>
                    </div>
                </div>
            </div>
            <div class="text-center mt-3">
                <a href="{{ route('beranda') }}" class="text-muted">Kembali ke beranda</a>
            </div>
        </div>
    </div>
@endsection
