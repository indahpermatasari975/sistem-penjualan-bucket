@extends('layouts.app')

@section('title', 'Daftar - Buket House')

@section('content')
<main class="auth-page">
    <div class="auth-card auth-register-card">
        <aside class="auth-visual auth-register-visual">
            <a href="{{ route('home') }}" class="auth-brand"><i class="bi bi-flower1"></i> Buket House</a>
            <div class="auth-visual-copy">
                <span class="auth-eyebrow">Temukan buket favorit Anda</span>
                <h1>Hal-hal indah pantas dirayakan.</h1>
                <p>Buat akun untuk memesan buket istimewa dan mengikuti setiap proses pesanan Anda.</p>
            </div>
            <div class="auth-visual-note"><i class="bi bi-gift-fill"></i> Hadiah kecil, kesan yang besar</div>
        </aside>

        <section class="auth-form-panel">
            <div class="auth-mobile-brand"><i class="bi bi-flower1"></i> Buket House</div>
            <div class="auth-heading">
                <span class="auth-heading-icon"><i class="bi bi-person-plus"></i></span>
                <h2>Buat akun baru</h2>
                <p>Daftar untuk mulai berbelanja di Buket House.</p>
            </div>

            @if($errors->any())<div class="alert alert-danger auth-alert"><i class="bi bi-exclamation-circle me-2"></i>{{ $errors->first() }}</div>@endif

            <form method="POST" action="{{ route('register') }}" class="auth-form">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Nama lengkap</label>
                    <div class="auth-input-wrap"><i class="bi bi-person"></i><input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Nama Anda" required autocomplete="name">@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                </div>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label for="email" class="form-label">Email <span class="auth-optional">(opsional)</span></label>
                        <div class="auth-input-wrap"><i class="bi bi-envelope"></i><input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" autocomplete="email">@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    </div>
                    <div class="col-sm-6">
                        <label for="phone" class="form-label">Nomor HP <span class="auth-optional">(opsional)</span></label>
                        <div class="auth-input-wrap"><i class="bi bi-telephone"></i><input id="phone" type="tel" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="08xxxxxxxxxx" autocomplete="tel">@error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    </div>
                </div>
                <p class="auth-field-hint"><i class="bi bi-info-circle"></i> Isi minimal salah satu: email atau nomor HP.</p>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="auth-input-wrap"><i class="bi bi-lock"></i><input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 6 karakter" required autocomplete="new-password"><button class="auth-password-toggle" type="button" aria-label="Tampilkan password" data-toggle-password="password"><i class="bi bi-eye"></i></button>@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                </div>
                <div class="mb-2">
                    <label for="password_confirmation" class="form-label">Konfirmasi password</label>
                    <div class="auth-input-wrap"><i class="bi bi-shield-lock"></i><input id="password_confirmation" type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required autocomplete="new-password"><button class="auth-password-toggle" type="button" aria-label="Tampilkan konfirmasi password" data-toggle-password="password_confirmation"><i class="bi bi-eye"></i></button></div>
                </div>
                <button type="submit" class="auth-submit">Buat akun <i class="bi bi-arrow-right"></i></button>
            </form>

            <p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
            <a href="{{ route('home') }}" class="auth-back"><i class="bi bi-arrow-left"></i> Kembali ke beranda</a>
        </section>
    </div>
</main>

<style>
    .auth-page{min-height:calc(100vh - 150px);display:grid;place-items:center;padding:40px 18px;background:radial-gradient(ellipse at 12% 10%,#ffe8ee 0,transparent 35%),linear-gradient(145deg,#fffaf7,#fff3f5 55%,#f5faf6)}
    .auth-card{display:grid;grid-template-columns:.88fr 1.12fr;width:min(100%,1050px);min-height:650px;overflow:hidden;border:1px solid #f4dfe4;border-radius:28px;background:#fff;box-shadow:0 22px 65px rgba(37,53,44,.13)}
    .auth-visual{position:relative;display:flex;flex-direction:column;justify-content:space-between;overflow:hidden;padding:34px;color:#fff;background:linear-gradient(180deg,rgba(19,54,40,.25),rgba(16,49,37,.9)),url("{{ asset('images/hero-buket.png') }}") center/cover no-repeat}.auth-visual::after{position:absolute;right:-65px;bottom:-90px;width:250px;height:250px;border:1px solid #ffffff42;border-radius:50%;content:"";box-shadow:0 0 0 28px #ffffff0e,0 0 0 58px #ffffff0a}
    .auth-brand{position:relative;z-index:1;display:inline-flex;align-items:center;gap:10px;width:max-content;color:#fff;font-family:'Playfair Display',serif;font-size:1.35rem;font-weight:700;text-decoration:none}.auth-brand i,.auth-mobile-brand i{color:#ff7898;font-size:1.65rem}.auth-visual-copy{position:relative;z-index:1;max-width:380px;margin-top:auto;margin-bottom:40px}.auth-eyebrow{display:inline-block;margin-bottom:13px;padding:7px 12px;border:1px solid #ffffff55;border-radius:30px;background:#ffffff1c;font-size:.8rem;letter-spacing:.03em}.auth-visual-copy h1{font-family:'Playfair Display',serif;font-size:clamp(2rem,3vw,2.8rem);font-weight:700;line-height:1.13}.auth-visual-copy p{max-width:340px;margin-top:15px;color:#f5f5f2;font-size:.98rem;line-height:1.7}.auth-visual-note{position:relative;z-index:1;color:#fff;font-size:.88rem}.auth-visual-note i{margin-right:7px;color:#ff7795}
    .auth-form-panel{display:flex;flex-direction:column;justify-content:center;padding:38px clamp(26px,4.2vw,56px)}.auth-mobile-brand{display:none;align-items:center;gap:8px;margin-bottom:23px;color:#1e3d2f;font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:700}.auth-heading{margin-bottom:22px}.auth-heading-icon{display:grid;place-items:center;width:45px;height:45px;margin-bottom:14px;border-radius:14px;background:#ffedf1;color:#e94f7b;font-size:1.3rem}.auth-heading h2{margin:0;color:#1e3d2f;font-family:'Playfair Display',serif;font-size:1.8rem;font-weight:700}.auth-heading p{margin:7px 0 0;color:#748078;font-size:.92rem}.auth-alert{border:0;border-radius:12px;font-size:.9rem}.auth-form .form-label{display:block;margin-bottom:7px;color:#293a32;font-size:.86rem;font-weight:650}.auth-optional{color:#8c9690;font-size:.74rem;font-weight:400}.auth-input-wrap{position:relative}.auth-input-wrap>i{position:absolute;top:17px;left:14px;z-index:2;color:#87928c}.auth-input-wrap .form-control{min-height:47px;padding:10px 42px;border:1px solid #e1e8e3;border-radius:11px;background:#fbfcfb;color:#26352e;font-size:.88rem;box-shadow:none}.auth-input-wrap .form-control:focus{border-color:#58a17d;background:#fff;box-shadow:0 0 0 4px #2a80521a}.auth-input-wrap .form-control::placeholder{color:#a2aaa5}.auth-input-wrap .is-invalid{background-image:none}.auth-password-toggle{position:absolute;top:23px;right:10px;z-index:2;display:grid;place-items:center;width:30px;height:30px;border:0;border-radius:8px;background:transparent;color:#77827b;transform:translateY(-50%)}.auth-password-toggle:hover{background:#eef6f0;color:#1e624b}.auth-field-hint{margin:8px 0 16px;color:#88938c;font-size:.77rem}.auth-field-hint i{margin-right:4px;color:#e77791}.auth-submit{display:flex;align-items:center;justify-content:center;gap:10px;width:100%;min-height:49px;margin-top:22px;border:0;border-radius:12px;background:linear-gradient(105deg,#28795d,#1e563f);color:#fff;font-weight:700;box-shadow:0 8px 18px #1e624b2a;transition:transform .2s,box-shadow .2s}.auth-submit:hover{transform:translateY(-1px);box-shadow:0 11px 22px #1e624b38}.auth-switch{margin:22px 0 0;color:#758078;text-align:center;font-size:.9rem}.auth-switch a{color:#28795d;font-weight:700;text-decoration:none}.auth-switch a:hover{text-decoration:underline}.auth-back{align-self:center;margin-top:19px;color:#849088;font-size:.82rem;text-decoration:none}.auth-back:hover{color:#28795d}
    @media(max-width:767.98px){.auth-page{min-height:auto;padding:28px 16px}.auth-card{grid-template-columns:1fr;width:min(100%,560px);min-height:auto;border-radius:22px}.auth-visual{display:none}.auth-form-panel{padding:32px clamp(22px,6vw,38px) 28px}.auth-mobile-brand{display:flex}.auth-heading-icon{display:none}.auth-heading{margin-bottom:19px}.auth-heading h2{font-size:1.65rem}}
    @media(max-width:420px){.auth-page{padding:18px 10px}.auth-form-panel{padding:26px 18px}.auth-form .row{--bs-gutter-x: .75rem}.auth-heading h2{font-size:1.52rem}}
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
