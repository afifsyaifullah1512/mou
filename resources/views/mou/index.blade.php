@extends('layouts.app')
@section('page-title','Daftar MOU')
@section('title','Daftar MOU — MOU Dashboard')
@section('content')

{{-- CRITICAL ALERT --}}
@if($criticalSoon->count() > 0)
<div class="alert alert-critical fade-up" style="margin-bottom:10px">
  <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
  <span><strong>PERINGATAN KRITIS!</strong> {{ $criticalSoon->count() }} MOU akan berakhir dalam 3 bulan ke depan. Segera tindaklanjuti!</span>
</div>
@endif

{{-- WARNING ALERT --}}
@if($warningSoon->count() > $criticalSoon->count())
@php $onlyWarning = $warningSoon->count() - $criticalSoon->count(); @endphp
<div class="alert alert-warning fade-up" style="margin-bottom:16px">
  <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
  <span>{{ $onlyWarning }} MOU akan berakhir dalam 6 bulan ke depan. Perlu perhatian.</span>
</div>
@endif

{{-- STATS --}}
@php
  $totalAll    = $mous->total();
  $totalActive = \App\Models\Mou::where('status','active')->count();
  $totalExp    = \App\Models\Mou::where('status','active')->whereDate('valid_until','<',now())->count();
@endphp
<div class="stats-grid fade-up fade-up-1">
  <div class="stat-card">
    <div class="stat-value">{{ $totalAll }}</div>
    <div class="stat-label">Total MOU</div>
  </div>
  <div class="stat-card">
    <div class="stat-value" style="color:var(--green)">{{ $totalActive }}</div>
    <div class="stat-label">Aktif</div>
  </div>
  <div class="stat-card">
    <div class="stat-value" style="color:var(--yellow)">{{ $warningSoon->count() }}</div>
    <div class="stat-label">Akan Berakhir</div>
  </div>
  <div class="stat-card">
    <div class="stat-value" style="color:var(--red)">{{ $totalExp }}</div>
    <div class="stat-label">Sudah Expired</div>
  </div>
</div>

{{-- TABLE CARD --}}
<div class="card fade-up fade-up-2">
  <div class="card-header">
    <div class="card-title">Daftar MOU</div>
    @if(Auth::user()->isAdmin())
    <a href="{{ route('mou.create') }}" class="btn btn-primary">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
      Tambah MOU
    </a>
    @endif
  </div>
  <div class="card-body">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Judul MOU</th>
            <th>Kategori</th>
            <th>Masa Berlaku</th>
            <th>Sisa Waktu</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        @forelse($mous as $i => $mou)
          @php
            $level    = $mou->notif_level;
            $rowClass = $level === 'critical' ? 'row-critical' : ($level === 'warning' ? 'row-warning' : '');
          @endphp
          <tr class="{{ $rowClass }}">
            <td style="color:var(--text4);font-size:0.75rem">{{ $mous->firstItem() + $i }}</td>
            <td>
              <div style="font-weight:600;color:var(--text)">{{ $mou->title }}</div>
              @if($mou->file_path)
              <div style="display:flex;align-items:center;gap:4px;font-size:0.72rem;color:var(--text4);margin-top:2px">
                <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                {{ $mou->file_name }}
              </div>
              @endif
            </td>
            <td>
              <span style="font-size:0.78rem;padding:3px 9px;background:var(--accent-light);color:var(--accent);border-radius:6px;font-weight:500">
                {{ $mou->category->name ?? '-' }}
              </span>
            </td>
            <td>
              <div style="font-size:0.82rem;font-weight:500">{{ $mou->valid_from->format('d M Y') }}</div>
              <div style="font-size:0.75rem;color:var(--text4)">s/d {{ $mou->valid_until->format('d M Y') }}</div>
            </td>
            <td>
              @if($mou->is_expired)
                <span class="countdown countdown-expired">Expired</span>
              @elseif($level === 'critical')
                <span class="countdown countdown-critical">🔴 {{ $mou->days_remaining }} hari</span>
              @elseif($level === 'warning')
                <span class="countdown countdown-warning">🟡 {{ $mou->days_remaining }} hari</span>
              @else
                <span class="countdown countdown-safe">✓ {{ $mou->days_remaining }} hari</span>
              @endif
            </td>
            <td>
              @if($mou->status === 'active')
                <span class="badge badge-active">● Aktif</span>
              @elseif($mou->status === 'expired')
                <span class="badge badge-expired">
                  <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                  Expired
                </span>
              @else
                <span class="badge badge-inactive">○ Nonaktif</span>
              @endif
            </td>
            <td>
              <div style="display:flex;gap:5px;flex-wrap:wrap;align-items:center">
                @if($mou->file_path)
                {{-- Tombol Lihat PDF → buka popup --}}
                <button
                  type="button"
                  class="btn btn-sm btn-outline"
                  onclick="openPdfModal('{{ route('mou.view', $mou) }}', '{{ addslashes($mou->title) }}')"
                  title="Lihat PDF">
                  <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                  </svg>
                  Lihat
                </button>
                <a href="{{ route('mou.download', $mou) }}" class="btn btn-sm btn-ghost" title="Download PDF">
                  <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                </a>
                @endif
                @if(Auth::user()->isAdmin())
                <a href="{{ route('mou.edit', $mou) }}" class="btn btn-sm btn-ghost">Edit</a>
                <form method="POST" action="{{ route('mou.destroy', $mou) }}" onsubmit="return confirm('Hapus MOU ini?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                </form>
                @endif
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" style="text-align:center;padding:40px;color:var(--text4)">
              Belum ada data MOU.
              @if(Auth::user()->isAdmin())
              <a href="{{ route('mou.create') }}" style="color:var(--accent);font-weight:600">Tambah sekarang</a>
              @endif
            </td>
          </tr>
        @endforelse
        </tbody>
      </table>
    </div>
    {{ $mous->links('vendor.pagination.custom') }}
  </div>
</div>

{{-- PDF VIEWER MODAL --}}
<div id="pdfModal" style="
  display:none;position:fixed;inset:0;z-index:500;
  background:rgba(15,23,42,0.55);backdrop-filter:blur(6px);
  align-items:center;justify-content:center;padding:20px
">
  <div style="
    background:#fff;border-radius:16px;box-shadow:0 25px 80px rgba(0,0,0,0.25);
    width:100%;max-width:900px;height:90vh;display:flex;flex-direction:column;
    overflow:hidden;animation:modalIn .25s ease
  ">
    {{-- Modal Header --}}
    <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 20px;border-bottom:1px solid var(--border);flex-shrink:0">
      <div style="display:flex;align-items:center;gap:10px">
        <div style="width:36px;height:36px;background:var(--accent-light);border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
          <svg width="18" height="18" fill="none" stroke="var(--accent)" stroke-width="2" viewBox="0 0 24 24">
            <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
        </div>
        <div>
          <div id="pdfTitle" style="font-size:0.9rem;font-weight:700;color:var(--text)">Dokumen MOU</div>
          <div style="font-size:0.72rem;color:var(--text4)">Preview PDF</div>
        </div>
      </div>
      <div style="display:flex;gap:8px;align-items:center">
        <a id="pdfDownloadBtn" href="#" class="btn btn-sm btn-ghost">
          <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
          Download
        </a>
        <button onclick="closePdfModal()" style="
          background:var(--surface2);border:1px solid var(--border);
          border-radius:8px;width:34px;height:34px;cursor:pointer;
          color:var(--text3);display:flex;align-items:center;justify-content:center;transition:all .15s
        " title="Tutup">
          <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>
    </div>
    {{-- PDF iFrame --}}
    <div style="flex:1;overflow:hidden;background:#f1f5f9;position:relative">
      <div id="pdfLoading" style="
        position:absolute;inset:0;display:flex;flex-direction:column;
        align-items:center;justify-content:center;gap:12px;color:var(--text4);font-size:0.85rem
      ">
        <div style="width:36px;height:36px;border:3px solid var(--border);border-top-color:var(--accent);border-radius:50%;animation:spin .7s linear infinite"></div>
        Memuat dokumen...
      </div>
      <iframe
        id="pdfFrame"
        src=""
        style="width:100%;height:100%;border:none;display:block"
        onload="document.getElementById('pdfLoading').style.display='none'"
      ></iframe>
    </div>
  </div>
</div>

@push('styles')
<style>
@keyframes modalIn{from{opacity:0;transform:scale(0.96)}to{opacity:1;transform:scale(1)}}
@keyframes spin{to{transform:rotate(360deg)}}
</style>
@endpush

@push('scripts')
<script>
function openPdfModal(url, title) {
  var modal = document.getElementById('pdfModal');
  var frame = document.getElementById('pdfFrame');
  var loading = document.getElementById('pdfLoading');

  document.getElementById('pdfTitle').textContent = title;
  document.getElementById('pdfDownloadBtn').href = url.replace('/view', '/download');

  loading.style.display = 'flex';
  frame.src = '';
  modal.style.display = 'flex';

  // Delay sedikit agar animasi modal terlihat dulu
  setTimeout(function(){ frame.src = url; }, 100);
  document.body.style.overflow = 'hidden';
}

function closePdfModal() {
  var modal = document.getElementById('pdfModal');
  modal.style.display = 'none';
  document.getElementById('pdfFrame').src = '';
  document.body.style.overflow = '';
}

// Klik backdrop → tutup
document.getElementById('pdfModal').addEventListener('click', function(e) {
  if (e.target === this) closePdfModal();
});

// ESC → tutup
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') closePdfModal();
});
</script>
@endpush
@endsection
