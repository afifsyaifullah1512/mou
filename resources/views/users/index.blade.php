@extends('layouts.app')
@section('page-title','Manajemen User')
@section('title','Manajemen User')
@section('content')

<div class="page-header fade-up">
  <div class="page-header-row">
    <div>
      <h2>Manajemen User</h2>
      <p>Kelola akun pengguna dan level akses</p>
    </div>
    <button class="btn btn-primary" onclick="document.getElementById('modalCreate').style.display='flex'">
      <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
      Tambah User
    </button>
  </div>
</div>

<div class="card fade-up fade-up-1">
  <div class="card-header">
    <div class="card-title">Daftar Pengguna</div>
    <span style="font-size:0.78rem;color:var(--text4)">{{ $users->total() }} pengguna terdaftar</span>
  </div>
  <div class="card-body">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Username</th>
            <th>Email</th>
            <th>Level</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        @forelse($users as $i => $u)
          <tr>
            <td style="color:var(--text4);font-size:0.75rem">{{ $users->firstItem() + $i }}</td>
            <td>
              <div style="display:flex;align-items:center;gap:10px">
                <div style="width:32px;height:32px;border-radius:8px;background:var(--accent);display:flex;align-items:center;justify-content:center;font-size:0.8rem;font-weight:700;color:#fff;flex-shrink:0">
                  {{ strtoupper(substr($u->name, 0, 1)) }}
                </div>
                <span style="font-weight:600;color:var(--text)">
                  {{ $u->name }}
                  @if($u->id === auth()->id())
                    <span style="font-size:0.68rem;color:var(--text4);font-weight:400">(Anda)</span>
                  @endif
                </span>
              </div>
            </td>
            <td style="color:var(--text3);font-size:0.83rem">{{ $u->username ?? '-' }}</td>
            <td style="color:var(--text3);font-size:0.83rem">{{ $u->email }}</td>
            <td>
              @if($u->role === 'admin')
                <span class="badge badge-active">
                  <svg width="9" height="9" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                  Administrator
                </span>
              @else
                <span class="badge badge-inactive">
                  <svg width="9" height="9" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                  User
                </span>
              @endif
            </td>
            <td>
              <div style="display:flex;gap:6px">
                <button class="btn btn-sm btn-outline"
                  onclick="openEdit({{ $u->id }},'{{ addslashes($u->name) }}','{{ $u->username }}','{{ $u->email }}','{{ $u->role }}')">
                  Edit
                </button>
                @if($u->id !== auth()->id())
                <form method="POST" action="{{ route('users.destroy', $u) }}" onsubmit="return confirm('Hapus user {{ addslashes($u->name) }}?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                </form>
                @endif
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text4)">Belum ada pengguna.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
    {{ $users->links('vendor.pagination.custom') }}
  </div>
</div>

{{-- MODAL TAMBAH USER --}}
<div id="modalCreate" class="modal-overlay" style="display:none" onclick="if(event.target===this)this.style.display='none'">
  <div class="modal">
    <h3>Tambah User Baru</h3>
    <form method="POST" action="{{ route('users.store') }}">
      @csrf
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Nama Lengkap <span style="color:var(--red)">*</span></label>
          <input type="text" name="name" class="form-control" placeholder="Contoh: Budi Santoso" required>
        </div>
        <div class="form-group">
          <label class="form-label">Username <span style="color:var(--red)">*</span></label>
          <input type="text" name="username" class="form-control" placeholder="budisantoso" required>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Email <span style="color:var(--red)">*</span></label>
        <input type="email" name="email" class="form-control" placeholder="budi@example.com" required>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Level Akses <span style="color:var(--red)">*</span></label>
          <select name="role" class="form-control" required>
            <option value="user">User (View & Download)</option>
            <option value="admin">Administrator (Full Access)</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Password <span style="color:var(--red)">*</span></label>
          <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
        </div>
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:4px">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('modalCreate').style.display='none'">Batal</button>
        <button type="submit" class="btn btn-primary">Buat Akun</button>
      </div>
    </form>
  </div>
</div>

{{-- MODAL EDIT USER --}}
<div id="modalEdit" class="modal-overlay" style="display:none" onclick="if(event.target===this)this.style.display='none'">
  <div class="modal">
    <h3>Edit User</h3>
    <form method="POST" id="editForm">
      @csrf @method('PUT')
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Nama Lengkap <span style="color:var(--red)">*</span></label>
          <input type="text" name="name" id="editName" class="form-control" required>
        </div>
        <div class="form-group">
          <label class="form-label">Username <span style="color:var(--red)">*</span></label>
          <input type="text" name="username" id="editUsername" class="form-control" required>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Email <span style="color:var(--red)">*</span></label>
        <input type="email" name="email" id="editEmail" class="form-control" required>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Level Akses <span style="color:var(--red)">*</span></label>
          <select name="role" id="editRole" class="form-control" required>
            <option value="user">User (View & Download)</option>
            <option value="admin">Administrator (Full Access)</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Password Baru <span style="color:var(--text4);font-weight:400">(kosongkan jika tidak diubah)</span></label>
          <input type="password" name="password" class="form-control" placeholder="Biarkan kosong">
        </div>
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:4px">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('modalEdit').style.display='none'">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function openEdit(id, name, username, email, role) {
  document.getElementById('editName').value     = name;
  document.getElementById('editUsername').value = username;
  document.getElementById('editEmail').value    = email;
  document.getElementById('editRole').value     = role;
  document.getElementById('editForm').action    = '/users/' + id;
  document.getElementById('modalEdit').style.display = 'flex';
}
@if(session('success') || $errors->any())
  // auto-open create modal on error
@endif
</script>
@endpush
@endsection
