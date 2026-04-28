@extends('layouts.app')
@section('page-title','Tambah MOU')
@section('title','Tambah MOU')
@section('content')
<div class="page-header fade-up">
  <div class="page-header-row">
    <div>
      <h2>Tambah MOU Baru</h2>
      <p>Isi form berikut untuk menambahkan dokumen MOU</p>
    </div>
    <a href="{{ route('mou.index') }}" class="btn btn-ghost">← Kembali</a>
  </div>
</div>

<form method="POST" action="{{ route('mou.store') }}" enctype="multipart/form-data">
@csrf
<div class="form-card fade-up fade-up-1">

  {{-- Judul --}}
  <div class="form-group">
    <label class="form-label">Judul / Nama MOU <span style="color:var(--red)">*</span></label>
    <input type="text" name="title" class="form-control" placeholder="Contoh: MOU Kerjasama Bidang Kesehatan" value="{{ old('title') }}" required>
    @error('title')<div class="form-error">{{ $message }}</div>@enderror
  </div>

  {{-- Kategori + Status --}}
  <div class="form-row">
    <div class="form-group">
      <label class="form-label">Kategori <span style="color:var(--red)">*</span></label>
      <div style="display:flex;gap:8px">
        <select name="category_id" id="categorySelect" class="form-control" required>
          <option value="">— Pilih Kategori —</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
          @endforeach
        </select>
        <button type="button" class="btn btn-outline" onclick="document.getElementById('modalKategori').style.display='flex'" style="padding:9px 12px;flex-shrink:0">+ Baru</button>
      </div>
      @error('category_id')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
      <label class="form-label">Status</label>
      <select name="status" class="form-control">
        <option value="active" {{ old('status','active') === 'active' ? 'selected' : '' }}>Aktif</option>
        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
      </select>
    </div>
  </div>

  {{-- Masa Berlaku --}}
  <div class="form-row">
    <div class="form-group">
      <label class="form-label">Berlaku Mulai <span style="color:var(--red)">*</span></label>
      <input type="date" name="valid_from" class="form-control" value="{{ old('valid_from') }}" required>
      @error('valid_from')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
      <label class="form-label">Berlaku Sampai <span style="color:var(--red)">*</span></label>
      <input type="date" name="valid_until" class="form-control" value="{{ old('valid_until') }}" required>
      @error('valid_until')<div class="form-error">{{ $message }}</div>@enderror
    </div>
  </div>

  {{-- Upload PDF --}}
  <div class="form-group">
    <label class="form-label">Upload File PDF</label>

    {{-- Jika ada file temp dari submit sebelumnya --}}
    @if(old('_temp_name'))
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;padding:10px 14px;background:#EFF6FF;border:1px solid #BFDBFE;border-radius:9px">
      <span style="font-size:1.1rem">📄</span>
      <span style="font-size:0.83rem;font-weight:600;color:#1D4ED8">{{ old('_temp_name') }}</span>
      <span style="font-size:0.74rem;color:#3B82F6;margin-left:auto">✓ File sudah diupload</span>
    </div>
    <p style="font-size:0.75rem;color:var(--text4);margin-bottom:8px">Upload ulang hanya jika ingin mengganti file di atas.</p>
    @endif

    <label class="file-drop" id="fileDrop" for="fileInput">
      <span class="file-drop-icon">
        <svg width="32" height="32" fill="none" stroke="var(--text4)" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto">
          <path d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
        </svg>
      </span>
      <span class="file-drop-text">Klik atau seret file PDF ke sini</span>
      <span class="file-name" id="fileName">Belum ada file dipilih</span>
    </label>
    <input type="file" name="file" id="fileInput" accept=".pdf" style="display:none" onchange="showFileName(this)">

    {{-- Hidden: simpan temp path agar ikut submit ulang --}}
    <input type="hidden" name="_temp_path" value="{{ old('_temp_path') }}">
    <input type="hidden" name="_temp_name" value="{{ old('_temp_name') }}">

    @error('file')<div class="form-error">{{ $message }}</div>@enderror
  </div>

  {{-- Catatan --}}
  <div class="form-group">
    <label class="form-label">Catatan (opsional)</label>
    <textarea name="notes" class="form-control" rows="3" placeholder="Tambahkan catatan tambahan...">{{ old('notes') }}</textarea>
  </div>

  <div style="display:flex;gap:10px;justify-content:flex-end;padding-top:8px;border-top:1px solid var(--border)">
    <a href="{{ route('mou.index') }}" class="btn btn-ghost">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan MOU</button>
  </div>
</div>
</form>

{{-- MODAL TAMBAH KATEGORI --}}
<div id="modalKategori" class="modal-overlay" style="display:none" onclick="if(event.target===this)this.style.display='none'">
  <div class="modal">
    <h3>Tambah Kategori Baru</h3>
    <form method="POST" action="{{ route('categories.store') }}">
      @csrf
      <div class="form-group">
        <label class="form-label">Nama Kategori <span style="color:var(--red)">*</span></label>
        <input type="text" name="name" class="form-control" placeholder="Contoh: Kerjasama Pendidikan" required>
      </div>
      <div class="form-group">
        <label class="form-label">Deskripsi (opsional)</label>
        <textarea name="description" class="form-control" rows="2" placeholder="Deskripsi singkat..."></textarea>
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('modalKategori').style.display='none'">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Kategori</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function showFileName(input){
  document.getElementById('fileName').textContent = input.files[0] ? input.files[0].name : 'Belum ada file dipilih';
}
var drop = document.getElementById('fileDrop');
drop.addEventListener('dragover',function(e){e.preventDefault();drop.classList.add('drag')});
drop.addEventListener('dragleave',function(){drop.classList.remove('drag')});
drop.addEventListener('drop',function(e){
  e.preventDefault();drop.classList.remove('drag');
  var f=e.dataTransfer.files[0];
  if(f&&f.type==='application/pdf'){
    document.getElementById('fileInput').files=e.dataTransfer.files;
    document.getElementById('fileName').textContent=f.name;
  }
});
</script>
@endpush
@endsection
