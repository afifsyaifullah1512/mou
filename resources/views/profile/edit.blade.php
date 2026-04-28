@extends('layouts.app')
@section('page-title','Profil Saya')
@section('title','Profil')
@section('content')

<div class="page-header fade-up">
  <div class="page-header-row">
    <div>
      <h2>Profil Saya</h2>
      <p>Kelola informasi akun dan password Anda</p>
    </div>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:start" class="fade-up fade-up-1">

  {{-- CARD: Info Profil --}}
  <div class="form-card">
    <div style="display:flex;align-items:center;gap:14px;margin-bottom:24px;padding-bottom:18px;border-bottom:1px solid var(--border)">
      <div style="width:52px;height:52px;border-radius:14px;background:var(--accent);display:flex;align-items:center;justify-content:center;font-size:1.4rem;font-weight:700;color:#fff;flex-shrink:0">
        {{ strtoupper(substr($user->name, 0, 1)) }}
      </div>
      <div>
        <div style="font-weight:700;font-size:1rem;color:var(--text)">{{ $user->name }}</div>
        <div style="font-size:0.78rem;color:var(--text4)">{{ $user->username ?? '-' }}</div>
      </div>
    </div>

    @if(session('success'))
      <div class="alert alert-success" style="margin-bottom:16px">✓ {{ session('success') }}</div>
    @endif

    <h3 style="font-size:0.85rem;font-weight:700;color:var(--text2);margin-bottom:14px">Informasi Akun</h3>

    <form method="POST" action="{{ route('profile.update') }}">
      @csrf @method('PATCH')

      <div class="form-group">
        <label class="form-label">Nama Lengkap <span style="color:var(--red)">*</span></label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        @error('name')<div class="form-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-group">
        <label class="form-label">Username <span style="color:var(--red)">*</span></label>
        <div style="position:relative">
          <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text4);font-size:0.9rem">@</span>
          <input type="text" name="username" class="form-control" style="padding-left:28px" value="{{ old('username', $user->username) }}" required>
        </div>
        @error('username')<div class="form-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-group">
        <label class="form-label">Email <span style="color:var(--red)">*</span></label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        @error('email')<div class="form-error">{{ $message }}</div>@enderror
      </div>

      <div style="padding-top:8px;border-top:1px solid var(--border);display:flex;justify-content:flex-end">
        <button type="submit" class="btn btn-primary">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
          Simpan Perubahan
        </button>
      </div>
    </form>
  </div>

  {{-- CARD: Ganti Password --}}
  <div class="form-card">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:24px;padding-bottom:18px;border-bottom:1px solid var(--border)">
      <div style="width:38px;height:38px;border-radius:10px;background:var(--accent-light);display:flex;align-items:center;justify-content:center">
        <svg width="18" height="18" fill="none" stroke="var(--accent)" stroke-width="2" viewBox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
      </div>
      <div>
        <div style="font-weight:700;font-size:0.88rem;color:var(--text)">Ganti Password</div>
        <div style="font-size:0.74rem;color:var(--text4)">Pastikan password baru minimal 6 karakter</div>
      </div>
    </div>

    @if(session('success_pass'))
      <div class="alert alert-success" style="margin-bottom:16px">✓ {{ session('success_pass') }}</div>
    @endif

    <form method="POST" action="{{ route('profile.password') }}">
      @csrf @method('PATCH')

      <div class="form-group">
        <label class="form-label">Password Saat Ini <span style="color:var(--red)">*</span></label>
        <input type="password" name="current_password" class="form-control" placeholder="••••••••" autocomplete="current-password">
        @error('current_password')<div class="form-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-group">
        <label class="form-label">Password Baru <span style="color:var(--red)">*</span></label>
        <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" autocomplete="new-password">
        @error('password')<div class="form-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-group">
        <label class="form-label">Konfirmasi Password Baru <span style="color:var(--red)">*</span></label>
        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru" autocomplete="new-password">
      </div>

      <div style="padding-top:8px;border-top:1px solid var(--border);display:flex;justify-content:flex-end">
        <button type="submit" class="btn btn-primary">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
          Update Password
        </button>
      </div>
    </form>
  </div>

</div>

@push('styles')
<style>
@media(max-width:700px){
  div[style*="grid-template-columns:1fr 1fr"]{grid-template-columns:1fr !important}
}
</style>
@endpush
@endsection
