@extends('layouts.app')
@section('page-title','Kategori')
@section('title','Manajemen Kategori')
@section('content')
<div class="page-header fade-up">
  <div class="page-header-row">
    <div>
      <h2>Manajemen Kategori</h2>
      <p>Kelola kategori untuk pengelompokan MOU</p>
    </div>
    <button class="btn btn-primary" onclick="document.getElementById('formAdd').style.display=document.getElementById('formAdd').style.display==='none'?'block':'none'">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
      Tambah Kategori
    </button>
  </div>
</div>

{{-- FORM TAMBAH --}}
<div id="formAdd" style="display:none" class="form-card fade-up" style="margin-bottom:20px">
  <h3 style="font-family:'Playfair Display',serif;font-size:1rem;color:var(--white);margin-bottom:18px">Tambah Kategori Baru</h3>
  <form method="POST" action="{{ route('categories.store') }}">
    @csrf
    <div class="form-row">
      <div class="form-group" style="margin-bottom:0">
        <label class="form-label">Nama Kategori <span style="color:#fca5a5">*</span></label>
        <input type="text" name="name" class="form-control" placeholder="Nama kategori" value="{{ old('name') }}" required>
        @error('name')<div class="form-error">{{ $message }}</div>@enderror
      </div>
      <div class="form-group" style="margin-bottom:0">
        <label class="form-label">Deskripsi</label>
        <input type="text" name="description" class="form-control" placeholder="Opsional" value="{{ old('description') }}">
      </div>
    </div>
    <div style="margin-top:16px;display:flex;gap:10px;justify-content:flex-end">
      <button type="button" class="btn btn-ghost" onclick="document.getElementById('formAdd').style.display='none'">Batal</button>
      <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
  </form>
</div>

{{-- TABLE --}}
<div class="card fade-up fade-up-2">
  <div class="card-header">
    <div class="card-title">Daftar Kategori</div>
    <span style="font-size:0.78rem;color:var(--slate)">{{ $categories->total() }} kategori terdaftar</span>
  </div>
  <div class="card-body">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Deskripsi</th>
            <th>Jumlah MOU</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        @forelse($categories as $i => $cat)
          <tr>
            <td style="color:#475569;font-size:0.75rem">{{ $categories->firstItem() + $i }}</td>
            <td style="font-weight:500;color:var(--white)">{{ $cat->name }}</td>
            <td style="color:#94a3b8;font-size:0.82rem">{{ $cat->description ?? '—' }}</td>
            <td>
              <span style="padding:3px 10px;background:rgba(201,168,76,0.1);color:var(--gold);border-radius:6px;font-size:0.78rem;font-weight:600">
                {{ $cat->mous_count }} MOU
              </span>
            </td>
            <td>
              <div style="display:flex;gap:6px">
                <button onclick="openEdit({{ $cat->id }},'{{ addslashes($cat->name) }}','{{ addslashes($cat->description ?? '') }}')" class="btn btn-sm btn-gold-outline">Edit</button>
                <form method="POST" action="{{ route('categories.destroy', $cat) }}" onsubmit="return confirm('Hapus kategori ini?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" style="text-align:center;padding:40px;color:#475569">Belum ada kategori. Tambah sekarang.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
    {{ $categories->links('vendor.pagination.custom') }}
  </div>
</div>

{{-- MODAL EDIT --}}
<div id="modalEdit" class="modal-overlay" style="display:none">
  <div class="modal">
    <h3>Edit Kategori</h3>
    <form method="POST" id="editForm">
      @csrf @method('PUT')
      <div class="form-group">
        <label class="form-label">Nama Kategori</label>
        <input type="text" name="name" id="editName" class="form-control" required>
      </div>
      <div class="form-group">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" id="editDesc" class="form-control" rows="2"></textarea>
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('modalEdit').style.display='none'">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function openEdit(id, name, desc){
  document.getElementById('editName').value = name;
  document.getElementById('editDesc').value = desc;
  document.getElementById('editForm').action = '/categories/' + id;
  document.getElementById('modalEdit').style.display = 'flex';
}
document.getElementById('modalEdit').addEventListener('click', function(e){
  if(e.target === this) this.style.display = 'none';
});
@if(old('name'))
  document.getElementById('formAdd').style.display = 'block';
@endif
</script>
@endpush
@endsection
