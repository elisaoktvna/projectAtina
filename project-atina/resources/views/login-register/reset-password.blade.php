<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Reset Password</title>

    {{-- (Salin semua <link> CSS dari file login.blade.php Anda ke sini) --}}
    <link href="{{ asset('asset/img/atina.png') }}" rel="icon">
    <link href="{{ asset('asset/img/apple-touch-icon.png') }}" rel="apple-touch-icon">
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
    <link href="{{ asset('asset/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('asset/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('asset/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('asset/css/style.css') }}" rel="stylesheet">
    <style>
        .password-toggle { position: relative; }
        .password-toggle .toggle-eye { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #6c757d; }
    </style>
</head>
<body>
    <main>
        <div class="container">
            <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

                            <div class="d-flex justify-content-center py-4">
                                <a href="/" class="logo d-flex align-items-center w-auto">
                                    <img src="{{ asset('asset/img/logoAtina.png') }}" alt="">
                                </a>
                            </div>

                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="pt-4 pb-2">
                                        <h5 class="card-title text-center pb-0 fs-4">Reset Password Anda</h5>
                                        <p class="text-center small">Masukkan password baru Anda.</p>
                                    </div>

                                    <form method="POST" action="{{ route('password.update') }}" class="row g-3 needs-validation" novalidate>
                                        @csrf

                                        {{-- Token dan Email (Tersembunyi tapi penting) --}}
                                        <input type="hidden" name="token" value="{{ $token }}">

                                        <div class="col-12">
                                            <label for="yourEmail" class="form-label">Email</label>
                                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" id="yourEmail" required value="{{ old('email', $email ?? '') }}">
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12">
                                            <label for="password" class="form-label">Password Baru</label>
                                            <div class="password-toggle">
                                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" id="password" required>
                                                <i class="bi bi-eye toggle-eye" data-target="password"></i>
                                            </div>
                                            @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12">
                                            <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                                            <div class="password-toggle">
                                                <input type="password" name="password_confirmation" class="form-control" id="password_confirmation" required>
                                                <i class="bi bi-eye toggle-eye" data-target="password_confirmation"></i>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <button class="btn btn-primary w-100" type="submit">Simpan Password Baru</button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    {{-- (Salin semua <script> dari file login.blade.php Anda ke sini) --}}
    <script src="{{ asset('asset/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('asset/js/main.js') }}"></script>
    <script>
        // Fungsi tampil/sembunyi password
        document.querySelectorAll('.toggle-eye').forEach(item => {
            item.addEventListener('click', function(e) {
                const targetId = e.target.dataset.target;
                const passwordInput = document.getElementById(targetId);
                if (passwordInput) {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    e.target.classList.toggle('bi-eye');
                    e.target.classList.toggle('bi-eye-slash');
                }
            });
        });
    </script>
</body>
</html>
