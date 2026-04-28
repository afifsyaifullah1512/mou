@extends('layouts.app')
@section('page-title','Edit MOU')
@section('title','Edit MOU')
@section('content')
<div class="page-header fade-up">
  <div class="page-header-row">
    <div>
      <h2>Edit MOU</h2>
      <p>{{ $mou->title }}</p>
    </div>
    <a href="{{ route('mou.index') }}" class="btn btn-ghost">← Kembali</a>
  </div>
</div>

<form method="POST" action="{{ route('mou.update', $mou) }}" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="form-card fade-up fade-up-1">

  <div class="form-group">
    <label class="form-label">Judul / Nama MOU <span style="color:#fca5a5">*</span></label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $mou->title) }}" required>
    @error('title')<div class="form-error">{{ $message }}</div>@enderror
  </div>

  <div class="form-row">
    <div class="form-group" style="margin-bottom:0">
      <label class="form-label">Kategori <span style="color:#fca5a5">*</span></label>
      <div style="display:flex;gap:8px">
        <select name="category_id" class="form-control" required>
          <option value="">— Pilih Kategori —</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ old('category_id', $mou->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
          @endforeach
        </select>
        <button type="button" class="btn btn-gold-outline" onclick="document.getElementById('modalKategori').style.display='flex'" style="white-space:nowrap;padding:9px 14px">+ Kategori</button>
      </div>
      @error('category_id')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group" style="margin-bottom:0">
      <label class="form-label">Status</label>
      <select name="status" class="form-control">
        <option value="active" {{ old('status', $mou->status) === 'active' ? 'selected' : '' }}>Aktif</option>
        <option value="inactive" {{ old('status', $mou->status) === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
      </select>
    </div>
  </div>

  <div style="height:20px"></div>

  <div class="form-row">
    <div class="form-group" style="margin-bottom:0">
      <label class="form-label">Berlaku Mulai <span style="color:#fca5a5">*</span></label>
      <input type="date" name="valid_from" class="form-control" value="{{ old('valid_from', $mou->valid_from->format('Y-m-d')) }}" required>
      @error('valid_from')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group" style="margin-bottom:0">
      <label class="form-label">Berlaku Sampai <span style="color:#fca5a5">*</span></label>
      <input type="date" name="valid_until" class="form-control" value="{{ old('valid_until', $mou->valid_until->format('Y-m-d')) }}" required>
      @error('valid_until')<div class="form-error">{{ $message }}</div>@enderror
    </div>
  </div>

  <div style="height:20px"></div>

  <div class="form-group">
    <label class="form-label">File PDF {{ $mou->file_path ? '(biarkan kosong jika tidak ingin mengganti)' : '' }}</label>
    @if($mou->file_path)
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;padding:10px 14px;background:rgba(201,168,76,0.07);border-radius:10px;border:1px solid rgba(201,168,76,0.15)">
      <span style="font-size:1.2rem">📄</span>
      <span style="font-size:0.82rem;color:var(--gold)">{{ $mou->file_name }}</span>
      <a href="{{ route('mou.download', $mou) }}" class="btn btn-sm btn-ghost" style="margin-left:auto">Download</a>
    </div>
    @endif
    <label class="file-drop" id="fileDrop" for="fileInput">
      <span class="file-drop-icon">
        <svg width="32" height="32" fill="none" stroke="var(--text4)" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto">
          <path d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
        </svg>
      </span>
      <span class="file-drop-text">Klik atau seret file PDF pengganti</span>
      <span class="file-name" id="fileName">Belum ada file dipilih</span>
    </label>
    <input type="file" name="file" id="fileInput" accept=".pdf" style="display:none" onchange="showFileName(this)">
    @error('file')<div class="form-error">{{ $message }}</div>@enderror
  </div>

  <div class="form-group">
    <label class="form-label">Catatan (opsional)</label>
    <textarea name="notes" class="form-control" rows="3">{{ old('notes', $mou->notes) }}</textarea>
  </div>

  <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:8px">
    <a href="{{ route('mou.index') }}" class="btn btn-ghost">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
  </div>
</div>
</form>

{{-- MODAL TAMBAH KATEGORI --}}
<div id="modalKategori" class="modal-overlay" style="display:none">
  <div class="modal">
    <h3>Tambah Kategori Baru</h3>
    <form method="POST" action="{{ route('categories.store') }}">
      @csrf
      <div class="form-group">
        <label class="form-label">Nama Kategori <span style="color:#fca5a5">*</span></label>
        <input type="text" name="name" class="form-control" placeholder="Nama kategori baru" required>
      </div>
      <div class="form-group">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="2"></textarea>
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('modalKategori').style.display='none'">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function showFileName(input){
  document.getElementById('fileName').textContent = input.files[0] ? input.files[0].name : 'Belum ada file dipilih';
}
var drop=document.getElementById('fileDrop');
drop.addEventListener('dragover',function(e){e.preventDefault();drop.classList.add('drag')});
drop.addEventListener('dragleave',function(){drop.classList.remove('drag')});
drop.addEventListener('drop',function(e){
  e.preventDefault();drop.classList.remove('drag');
  var f=e.dataTransfer.files[0];
  if(f&&f.type==='application/pdf'){document.getElementById('fileInput').files=e.dataTransfer.files;document.getElementById('fileName').textContent=f.name;}
});
</script>
@endpush
@endsection
