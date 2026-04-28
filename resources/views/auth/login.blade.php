<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — MOU Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Plus Jakarta Sans',sans-serif;background:#F0F2F5;min-height:100vh;display:flex;align-items:center;justify-content:center}

.login-wrap{width:100%;max-width:400px;padding:16px}
@keyframes slideUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
.login-card{background:#fff;border:1px solid #E2E8F0;border-radius:20px;padding:36px 32px;box-shadow:0 4px 30px rgba(0,0,0,0.08);animation:slideUp .4s ease both}

.login-logo{text-align:center;margin-bottom:28px}
.login-icon{width:56px;height:56px;border-radius:14px;background:#2563EB;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;font-size:1.6rem;box-shadow:0 4px 14px rgba(37,99,235,0.3)}
.login-logo h1{font-size:1.4rem;font-weight:700;color:#0F172A;letter-spacing:-0.3px}
.login-logo p{font-size:0.75rem;color:#94A3B8;margin-top:3px;letter-spacing:0.5px}

.form-group{margin-bottom:16px}
.form-label{display:block;font-size:0.78rem;font-weight:600;color:#334155;margin-bottom:6px}
.form-control{width:100%;padding:10px 14px;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:10px;color:#0F172A;font-size:0.87rem;font-family:'Plus Jakarta Sans',sans-serif;outline:none;transition:border-color .15s,box-shadow .15s}
.form-control:focus{border-color:#2563EB;box-shadow:0 0 0 3px rgba(37,99,235,0.1);background:#fff}
.form-control::placeholder{color:#CBD5E1}
.form-error{font-size:0.74rem;color:#DC2626;margin-top:4px}

.btn-login{width:100%;padding:11px;background:#2563EB;color:#fff;font-weight:700;font-size:0.88rem;font-family:'Plus Jakarta Sans',sans-serif;border:none;border-radius:10px;cursor:pointer;transition:all .2s;margin-top:6px;box-shadow:0 2px 10px rgba(37,99,235,0.25)}
.btn-login:hover{background:#1D4ED8;transform:translateY(-1px);box-shadow:0 4px 18px rgba(37,99,235,0.35)}

.alert-error{background:#FEF2F2;border:1px solid #FECACA;color:#991B1B;padding:11px 14px;border-radius:9px;font-size:0.82rem;margin-bottom:16px}
.divider{border-top:1px solid #F1F5F9;margin:22px 0}
.login-footer{text-align:center;font-size:0.73rem;color:#94A3B8;margin-top:20px}
</style>
</head>
<body>
<div class="login-wrap">
  <div class="login-card">
    <div class="login-logo">
      <div class="login-icon">
        <svg width="26" height="26" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
          <path d="M3 6l9-3 9 3M3 6v14l9 3 9-3V6M12 3v18M3 10h18M3 14h18"/>
        </svg>
      </div>
      <h1>MOU Dashboard</h1>
      <p>Document Management System</p>
    </div>

    @if($errors->any())
    <div class="alert-error">Email atau password tidak sesuai. Silakan coba lagi.</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf
      <div class="form-group">
        <label class="form-label">Email atau Username</label>
        <input type="text" name="login" class="form-control" placeholder="admin atau admin@mou.local" value="{{ old('login') }}" required autofocus autocomplete="username">
        @error('login')<div class="form-error">{{ $message }}</div>@enderror
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="••••••••" required autocomplete="current-password">
        @error('password')<div class="form-error">{{ $message }}</div>@enderror
      </div>
      <button type="submit" class="btn-login">Masuk ke Dashboard →</button>
    </form>

    <div class="login-footer">
      MOU Dashboard © {{ date('Y') }}<br>
      <span style="color:#CBD5E1">by</span> <span style="color:#2563EB;font-weight:600">Afif Syaifullah</span>
    </div>
  </div>
</div>
</body>
</html>
