@extends('layouts.app')

@section('title', 'Masuk - Buket House')

@section('content')
<main class="auth-page">
    <div class="auth-card auth-login-card">
        <aside class="auth-visual auth-login-visual">
            <a href="{{ route('home') }}" class="auth-brand"><i class="bi bi-flower1"></i> Buket House</a>
            <div class="auth-visual-copy">
                <span class="auth-eyebrow">Selamat datang kembali</span>
                <h1>Setiap momen indah dimulai dari sini.</h1>
                <p>Masuk untuk melanjutkan belanja dan melihat kabar terbaru pesanan buket Anda.</p>
            </div>
            <div class="auth-visual-note"><i class="bi bi-heart-fill"></i> Dirangkai dengan sepenuh hati</div>
        </aside>

        <section class="auth-form-panel">
            <div class="auth-mobile-brand"><i class="bi bi-flower1"></i> Buket House</div>
            <div class="auth-heading">
                <span class="auth-heading-icon"><i class="bi bi-person-check"></i></span>
                <h2>Masuk ke akun Anda</h2>
                <p>Gunakan email atau nomor handphone yang terdaftar.</p>
            </div>

            @if(session('success'))<div class="alert alert-success auth-alert"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>@endif
            @if(session('info'))<div class="alert alert-info auth-alert"><i class="bi bi-info-circle me-2"></i>{{ session('info') }}</div>@endif
            @if($errors->any())<div class="alert alert-danger auth-alert"><i class="bi bi-exclamation-circle me-2"></i>{{ $errors->first() }}</div>@endif

            <form method="POST" action="{{ route('login') }}" class="auth-form">
                @csrf
                <div class="mb-3">
                    <label for="login" class="form-label">Email atau Nomor HP</label>
                    <div class="auth-input-wrap"><i class="bi bi-person"></i><input id="login" type="text" name="login" value="{{ old('login') }}" class="form-control @error('login') is-invalid @enderror" placeholder="nama@email.com atau 08xxxxxxxxxx" required autofocus autocomplete="username"></div>
                </div>
                <div class="mb-2">
                    <label for="password" class="form-label">Password</label>
                    <div class="auth-input-wrap"><i class="bi bi-lock"></i><input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password" required autocomplete="current-password"><button class="auth-password-toggle" type="button" aria-label="Tampilkan password" data-toggle-password="password"><i class="bi bi-eye"></i></button></div>
                </div>
                <button type="submit" class="auth-submit">Masuk <i class="bi bi-arrow-right"></i></button>
            </form>

            <p class="auth-switch">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
            <a href="{{ route('home') }}" class="auth-back"><i class="bi bi-arrow-left"></i> Kembali ke beranda</a>
        </section>
    </div>
</main>

<style>
    .auth-page{min-height:calc(100vh - 150px);display:grid;place-items:center;padding:48px 18px;background:radial-gradient(ellipse at 12% 10%,#ffe8ee 0,transparent 35%),linear-gradient(145deg,#fffaf7,#fff3f5 55%,#f5faf6)}
    .auth-card{display:grid;grid-template-columns: .92fr 1.08fr;width:min(100%,1000px);min-height:590px;overflow:hidden;border:1px solid #f4dfe4;border-radius:28px;background:#fff;box-shadow:0 22px 65px rgba(37,53,44,.13)}
    .auth-visual{position:relative;display:flex;flex-direction:column;justify-content:space-between;overflow:hidden;padding:34px;color:#fff;background:linear-gradient(180deg,rgba(19,54,40,.25),rgba(16,49,37,.9)),url("{{ asset('images/hero-buket.png') }}") center/cover no-repeat}
    .auth-visual::after{position:absolute;right:-65px;bottom:-90px;width:250px;height:250px;border:1px solid #ffffff42;border-radius:50%;content:"";box-shadow:0 0 0 28px #ffffff0e,0 0 0 58px #ffffff0a}
    .auth-brand{position:relative;z-index:1;display:inline-flex;align-items:center;gap:10px;width:max-content;color:#fff;font-family:'Playfair Display',serif;font-size:1.35rem;font-weight:700;text-decoration:none}.auth-brand i,.auth-mobile-brand i{color:#ff7898;font-size:1.65rem}
    .auth-visual-copy{position:relative;z-index:1;max-width:380px;margin-top:auto;margin-bottom:40px}.auth-eyebrow{display:inline-block;margin-bottom:13px;padding:7px 12px;border:1px solid #ffffff55;border-radius:30px;background:#ffffff1c;font-size:.8rem;letter-spacing:.03em}.auth-visual-copy h1{font-family:'Playfair Display',serif;font-size:clamp(2rem,3vw,2.8rem);font-weight:700;line-height:1.13}.auth-visual-copy p{max-width:340px;margin-top:15px;color:#f5f5f2;font-size:.98rem;line-height:1.7}.auth-visual-note{position:relative;z-index:1;color:#fff;font-size:.88rem}.auth-visual-note i{margin-right:7px;color:#ff7795}
    .auth-form-panel{display:flex;flex-direction:column;justify-content:center;padding:56px clamp(28px,5vw,66px)}.auth-mobile-brand{display:none;align-items:center;gap:8px;margin-bottom:28px;color:#1e3d2f;font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:700}.auth-heading{margin-bottom:27px}.auth-heading-icon{display:grid;place-items:center;width:48px;height:48px;margin-bottom:18px;border-radius:15px;background:#ffedf1;color:#e94f7b;font-size:1.35rem}.auth-heading h2{margin:0;color:#1e3d2f;font-family:'Playfair Display',serif;font-size:1.85rem;font-weight:700}.auth-heading p{margin:8px 0 0;color:#748078;font-size:.94rem}.auth-alert{border:0;border-radius:12px;font-size:.9rem}.auth-form .form-label{margin-bottom:8px;color:#293a32;font-size:.9rem;font-weight:650}.auth-input-wrap{position:relative}.auth-input-wrap>i{position:absolute;top:50%;left:15px;z-index:2;color:#87928c;transform:translateY(-50%)}.auth-input-wrap .form-control{min-height:50px;padding:12px 44px;border:1px solid #e1e8e3;border-radius:12px;background:#fbfcfb;color:#26352e;font-size:.93rem;box-shadow:none}.auth-input-wrap .form-control:focus{border-color:#58a17d;background:#fff;box-shadow:0 0 0 4px #2a80521a}.auth-input-wrap .form-control::placeholder{color:#a2aaa5}.auth-password-toggle{position:absolute;top:50%;right:12px;display:grid;place-items:center;width:30px;height:30px;border:0;border-radius:8px;background:transparent;color:#77827b;transform:translateY(-50%)}.auth-password-toggle:hover{background:#eef6f0;color:#1e624b}.auth-submit{display:flex;align-items:center;justify-content:center;gap:10px;width:100%;min-height:51px;margin-top:25px;border:0;border-radius:12px;background:linear-gradient(105deg,#28795d,#1e563f);color:#fff;font-weight:700;box-shadow:0 8px 18px #1e624b2a;transition:transform .2s,box-shadow .2s}.auth-submit:hover{transform:translateY(-1px);box-shadow:0 11px 22px #1e624b38}.auth-switch{margin:25px 0 0;color:#758078;text-align:center;font-size:.91rem}.auth-switch a{color:#28795d;font-weight:700;text-decoration:none}.auth-switch a:hover{text-decoration:underline}.auth-back{align-self:center;margin-top:25px;color:#849088;font-size:.84rem;text-decoration:none}.auth-back:hover{color:#28795d}
    @media(max-width:767.98px){.auth-page{min-height:auto;padding:30px 16px}.auth-card{grid-template-columns:1fr;width:min(100%,520px);min-height:auto;border-radius:22px}.auth-visual{display:none}.auth-form-panel{padding:36px clamp(24px,7vw,42px) 32px}.auth-mobile-brand{display:flex}.auth-heading-icon{width:43px;height:43px;margin-bottom:14px}.auth-heading h2{font-size:1.65rem}.auth-back{margin-top:20px}}
    @media(max-width:380px){.auth-page{padding:20px 10px}.auth-form-panel{padding:28px 20px}.auth-heading h2{font-size:1.5rem}}
</style>

@push('scripts')
<script>
    document.querySelectorAll('[data-toggle-password]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.togglePassword);
            const visible = input.type === 'password';
            input.type = visible ? 'text' : 'password';
            button.innerHTML = `<i class="bi bi-eye${visible ? '-slash' : ''}"></i>`;
            button.setAttribute('aria-label', visible ? 'Sembunyikan password' : 'Tampilkan password');
        });
    });
</script>
@endpush
@endsection
