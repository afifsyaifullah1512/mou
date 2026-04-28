<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'MOU Dashboard')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#F0F2F5;
  --surface:#FFFFFF;
  --surface2:#F8FAFC;
  --border:#E2E8F0;
  --border2:#CBD5E1;
  --text:#0F172A;
  --text2:#334155;
  --text3:#64748B;
  --text4:#94A3B8;
  --accent:#2563EB;
  --accent-light:#EFF6FF;
  --accent-border:#BFDBFE;
  --red:#DC2626;
  --red-light:#FEF2F2;
  --red-border:#FECACA;
  --red-glow:rgba(220,38,38,0.6);
  --yellow:#D97706;
  --yellow-light:#FFFBEB;
  --yellow-border:#FDE68A;
  --yellow-glow:rgba(217,119,6,0.5);
  --green:#059669;
  --green-light:#ECFDF5;
  --sidebar-w:240px;
}
body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;display:flex}

/* SIDEBAR */
.sidebar{width:var(--sidebar-w);background:var(--surface);border-right:1px solid var(--border);display:flex;flex-direction:column;position:fixed;top:0;left:0;height:100vh;z-index:100;box-shadow:0 0 20px rgba(0,0,0,0.04)}
.sidebar-brand{padding:24px 20px 18px;border-bottom:1px solid var(--border)}
.sidebar-brand h1{font-size:1.15rem;font-weight:700;color:var(--text);letter-spacing:-0.3px;display:flex;align-items:center;gap:8px}
.sidebar-brand .brand-icon{width:30px;height:30px;background:var(--accent);border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:0.9rem;color:#fff;flex-shrink:0}
.sidebar-brand span{font-size:0.68rem;color:var(--text4);font-weight:400;letter-spacing:0.5px;margin-top:3px;display:block}
.sidebar-nav{flex:1;padding:12px 10px;overflow-y:auto}
.nav-label{font-size:0.62rem;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--text4);padding:8px 10px 4px}
.nav-item{display:flex;align-items:center;gap:9px;padding:9px 12px;color:var(--text3);text-decoration:none;font-size:0.85rem;font-weight:500;transition:all .15s;border-radius:8px;margin:1px 0}
.nav-item:hover{color:var(--text);background:var(--bg)}
.nav-item.active{color:var(--accent);background:var(--accent-light);font-weight:600}
.nav-item svg{width:16px;height:16px;flex-shrink:0}
.sidebar-footer{padding:14px;border-top:1px solid var(--border)}
.sidebar-user{display:flex;align-items:center;gap:10px;padding:10px;border-radius:10px;background:var(--surface2)}
.avatar{width:32px;height:32px;border-radius:8px;background:var(--accent);display:flex;align-items:center;justify-content:center;font-size:0.78rem;font-weight:700;color:#fff;flex-shrink:0}
.user-name{font-size:0.82rem;font-weight:600;color:var(--text)}
.user-role{font-size:0.68rem;color:var(--text4)}

/* TOPBAR */
.topbar{position:fixed;top:0;left:var(--sidebar-w);right:0;height:58px;background:var(--surface);border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;padding:0 28px;z-index:99;box-shadow:0 1px 4px rgba(0,0,0,0.04)}
.topbar-title{font-size:1rem;font-weight:700;color:var(--text)}
.topbar-right{display:flex;align-items:center;gap:12px}

/* BELL NOTIFICATION */
.notif-wrap{position:relative}
.notif-btn{background:none;border:1px solid var(--border);cursor:pointer;padding:7px 9px;border-radius:9px;display:flex;align-items:center;justify-content:center;transition:all .2s;position:relative;background:var(--surface2)}
.notif-btn:hover{background:var(--bg);border-color:var(--border2)}
.notif-btn svg{width:18px;height:18px;color:var(--text3);transition:color .2s}
.notif-btn.safe svg{color:var(--text3)}
.notif-btn.warning svg{color:var(--yellow);filter:drop-shadow(0 0 3px var(--yellow-glow))}
.notif-btn.critical svg{color:var(--red)}
@keyframes bell-pulse{
  0%,100%{filter:drop-shadow(0 0 2px var(--red-glow));transform:scale(1)}
  50%{filter:drop-shadow(0 0 10px var(--red-glow)) drop-shadow(0 0 18px var(--red-glow));transform:scale(1.08)}
}
.notif-btn.critical svg{animation:bell-pulse 1.8s ease-in-out infinite}
.notif-badge{position:absolute;top:-5px;right:-5px;min-width:18px;height:18px;border-radius:9px;font-size:0.6rem;font-weight:700;display:flex;align-items:center;justify-content:center;padding:0 4px;border:2px solid var(--surface)}
.notif-badge.warning{background:var(--yellow);color:#fff}
.notif-badge.critical{background:var(--red);color:#fff}
@keyframes badge-pulse{
  0%,100%{box-shadow:0 0 0 0 var(--red-glow)}
  50%{box-shadow:0 0 0 5px rgba(220,38,38,0)}
}
.notif-badge.critical{animation:badge-pulse 1.8s ease-in-out infinite}

/* NOTIF DROPDOWN */
.notif-dropdown{position:absolute;top:calc(100% + 8px);right:0;width:330px;background:var(--surface);border:1px solid var(--border);border-radius:14px;box-shadow:0 8px 40px rgba(0,0,0,0.12);overflow:hidden;display:none;z-index:200}
.notif-dropdown.open{display:block;animation:fadeDown .18s ease}
@keyframes fadeDown{from{opacity:0;transform:translateY(-6px)}to{opacity:1;transform:translateY(0)}}
.notif-header{padding:12px 16px;border-bottom:1px solid var(--border);font-size:0.8rem;font-weight:700;color:var(--text);display:flex;align-items:center;gap:6px}
.notif-list{max-height:300px;overflow-y:auto}
.notif-empty{padding:24px;text-align:center;color:var(--text4);font-size:0.82rem}
.notif-item{padding:11px 16px;border-bottom:1px solid var(--border);display:flex;gap:10px;align-items:flex-start;transition:background .1s}
.notif-item:hover{background:var(--surface2)}
.notif-item:last-child{border-bottom:none}
.notif-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0;margin-top:5px}
.notif-dot.critical{background:var(--red);box-shadow:0 0 6px var(--red-glow)}
.notif-dot.warning{background:var(--yellow)}
.notif-item-title{font-size:0.82rem;font-weight:600;color:var(--text);margin-bottom:2px;line-height:1.3}
.notif-item-sub{font-size:0.72rem;color:var(--text4)}

/* LOGOUT BTN */
.logout-btn{display:flex;align-items:center;gap:6px;padding:7px 14px;border-radius:9px;background:var(--surface2);border:1px solid var(--border);color:var(--text3);font-size:0.82rem;font-weight:500;cursor:pointer;text-decoration:none;transition:all .2s;font-family:'Plus Jakarta Sans',sans-serif}
.logout-btn:hover{background:var(--red-light);border-color:var(--red-border);color:var(--red)}

/* MAIN */
.main{margin-left:var(--sidebar-w);padding-top:58px;flex:1;min-height:100vh}
.content{padding:28px 32px}

/* PAGE HEADER */
.page-header{margin-bottom:22px}
.page-header h2{font-size:1.35rem;font-weight:700;color:var(--text);letter-spacing:-0.3px}
.page-header p{font-size:0.82rem;color:var(--text3);margin-top:2px}
.page-header-row{display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:10px}

/* ALERTS */
.alert{padding:12px 16px;border-radius:10px;font-size:0.84rem;margin-bottom:10px;display:flex;align-items:center;gap:10px;font-weight:500;border:1px solid}
.alert-success{background:var(--green-light);border-color:#A7F3D0;color:#065F46}
.alert-error{background:var(--red-light);border-color:var(--red-border);color:#991B1B}
.alert-warning{background:var(--yellow-light);border-color:var(--yellow-border);color:#92400E}
.alert-critical{background:var(--red-light);border-color:var(--red-border);color:#991B1B}
@keyframes glow-red{
  0%,100%{box-shadow:0 0 0 0 rgba(220,38,38,0.1)}
  50%{box-shadow:0 0 16px 3px rgba(220,38,38,0.15)}
}
.alert-critical{animation:glow-red 2s ease-in-out infinite}

/* CARD */
.card{background:var(--surface);border:1px solid var(--border);border-radius:14px;overflow:hidden;box-shadow:0 1px 4px rgba(0,0,0,0.04)}
.card-header{padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
.card-title{font-size:0.88rem;font-weight:700;color:var(--text)}
.card-body{padding:0}

/* TABLE */
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse}
thead th{background:var(--surface2);padding:11px 16px;text-align:left;font-size:0.7rem;font-weight:700;letter-spacing:0.8px;text-transform:uppercase;color:var(--text3);border-bottom:1px solid var(--border)}
tbody tr{border-bottom:1px solid var(--border);transition:background .1s}
tbody tr:hover{background:#FAFBFF}
tbody tr:last-child{border-bottom:none}
tbody td{padding:12px 16px;font-size:0.84rem;color:var(--text2);vertical-align:middle}
tbody tr.row-critical{background:#FFF5F5}
@keyframes row-glow{
  0%,100%{box-shadow:inset 4px 0 0 0 rgba(220,38,38,0.4)}
  50%{box-shadow:inset 4px 0 0 0 rgba(220,38,38,0.8)}
}
tbody tr.row-critical{animation:row-glow 2s ease-in-out infinite;border-left:3px solid var(--red)}
tbody tr.row-warning{background:#FFFBF0;border-left:3px solid var(--yellow)}

/* BADGES */
.badge{display:inline-flex;align-items:center;gap:4px;padding:3px 9px;border-radius:20px;font-size:0.71rem;font-weight:600}
.badge-active{background:var(--green-light);color:#065F46;border:1px solid #A7F3D0}
.badge-inactive{background:var(--surface2);color:var(--text3);border:1px solid var(--border)}
.badge-critical{background:var(--red-light);color:#991B1B;border:1px solid var(--red-border)}
.badge-warning{background:var(--yellow-light);color:#92400E;border:1px solid var(--yellow-border)}
.badge-safe{background:var(--green-light);color:#065F46;border:1px solid #A7F3D0}
.badge-expired{background:var(--surface2);color:var(--text4);border:1px solid var(--border)}

/* BUTTONS */
.btn{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:9px;font-size:0.83rem;font-weight:600;cursor:pointer;text-decoration:none;border:none;transition:all .15s;font-family:'Plus Jakarta Sans',sans-serif;white-space:nowrap}
.btn-primary{background:var(--accent);color:#fff;box-shadow:0 2px 8px rgba(37,99,235,0.25)}
.btn-primary:hover{background:#1D4ED8;box-shadow:0 4px 14px rgba(37,99,235,0.35);transform:translateY(-1px)}
.btn-sm{padding:5px 11px;font-size:0.75rem;border-radius:7px}
.btn-ghost{background:var(--surface2);color:var(--text3);border:1px solid var(--border)}
.btn-ghost:hover{background:var(--bg);color:var(--text)}
.btn-danger{background:var(--red-light);color:var(--red);border:1px solid var(--red-border)}
.btn-danger:hover{background:#FEE2E2}
.btn-outline{background:transparent;color:var(--accent);border:1px solid var(--accent-border)}
.btn-outline:hover{background:var(--accent-light)}

/* FORM */
.form-group{margin-bottom:18px}
.form-label{display:block;font-size:0.78rem;font-weight:600;color:var(--text2);margin-bottom:6px}
.form-control{width:100%;padding:9px 13px;background:var(--surface);border:1px solid var(--border);border-radius:9px;color:var(--text);font-size:0.86rem;font-family:'Plus Jakarta Sans',sans-serif;transition:border-color .15s,box-shadow .15s;outline:none}
.form-control:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(37,99,235,0.1)}
.form-control::placeholder{color:var(--text4)}
.form-error{font-size:0.74rem;color:var(--red);margin-top:4px}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px}
@media(max-width:640px){.form-row{grid-template-columns:1fr}}
.form-card{background:var(--surface);border:1px solid var(--border);border-radius:14px;padding:24px;box-shadow:0 1px 4px rgba(0,0,0,0.04)}

/* FILE UPLOAD */
.file-drop{border:2px dashed var(--border2);border-radius:10px;padding:24px;text-align:center;cursor:pointer;transition:all .2s;background:var(--surface2);display:block;width:100%}
.file-drop:hover,.file-drop.drag{border-color:var(--accent);background:var(--accent-light)}
.file-drop-icon{font-size:1.8rem;margin-bottom:6px;display:block}
.file-drop-text{font-size:0.82rem;color:var(--text3)}
.file-drop .file-name{color:var(--accent);font-weight:600;font-size:0.83rem;margin-top:6px;display:block}

/* COUNTDOWN */
.countdown{display:inline-flex;align-items:center;gap:4px;font-size:0.78rem;font-weight:600}
.countdown-safe{color:var(--green)}
.countdown-warning{color:var(--yellow)}
.countdown-critical{color:var(--red)}
@keyframes blink{0%,100%{opacity:1}50%{opacity:0.45}}
.countdown-critical{animation:blink 2s ease-in-out infinite}
.countdown-expired{color:var(--text4);font-style:italic}

/* PAGINATION */
.pagination{display:flex;gap:4px;margin-top:12px;justify-content:flex-end;padding:0 8px 12px}
.pagination a,.pagination span{padding:5px 11px;border-radius:7px;font-size:0.77rem;text-decoration:none;color:var(--text3);background:var(--surface);border:1px solid var(--border);transition:all .15s}
.pagination .active span,.pagination a:hover{background:var(--accent);color:#fff;border-color:var(--accent)}

/* MODAL */
.modal-overlay{position:fixed;inset:0;background:rgba(15,23,42,0.4);backdrop-filter:blur(4px);z-index:300;display:flex;align-items:center;justify-content:center;padding:16px}
.modal{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:24px;width:100%;max-width:460px;box-shadow:0 20px 60px rgba(0,0,0,0.15)}
.modal h3{font-size:1.05rem;font-weight:700;color:var(--text);margin-bottom:18px}

/* STATS */
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(155px,1fr));gap:14px;margin-bottom:22px}
.stat-card{background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:16px 18px;box-shadow:0 1px 4px rgba(0,0,0,0.04)}
.stat-value{font-size:1.8rem;font-weight:700;color:var(--text);line-height:1}
.stat-label{font-size:0.73rem;color:var(--text4);margin-top:4px;font-weight:500}

/* SCROLL */
::-webkit-scrollbar{width:5px;height:5px}
::-webkit-scrollbar-track{background:transparent}
::-webkit-scrollbar-thumb{background:var(--border2);border-radius:10px}
::-webkit-scrollbar-thumb:hover{background:var(--text4)}

/* ANIMATIONS */
@keyframes fadeUp{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:translateY(0)}}
.fade-up{animation:fadeUp .35s ease both}
.fade-up-1{animation-delay:.05s}
.fade-up-2{animation-delay:.1s}
.fade-up-3{animation-delay:.15s}
.fade-up-4{animation-delay:.2s}
</style>
@stack('styles')
</head>
<body>

<aside class="sidebar">
  <div class="sidebar-brand">
    <h1>
      <span class="brand-icon">
        <svg width="17" height="17" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
          <path d="M3 6l9-3 9 3M3 6v14l9 3 9-3V6M12 3v18M3 10h18M3 14h18"/>
        </svg>
      </span>
      MOU
    </h1>
    <span>Document Management</span>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-label">Menu</div>
    <a href="{{ route('mou.index') }}" class="nav-item {{ request()->routeIs('mou.*') ? 'active' : '' }}">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
      Daftar MOU
    </a>
    @if(Auth::user()->isAdmin())
    <a href="{{ route('categories.index') }}" class="nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
      Kategori
    </a>
    <div class="nav-label" style="margin-top:8px">Admin</div>
    <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
      Manajemen User
    </a>
    @endif
    <div class="nav-label" style="margin-top:8px">Akun</div>
    <a href="{{ route('profile.edit') }}" class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
      Profil Saya
    </a>
  </nav>
  <div class="sidebar-footer">
    <a href="{{ route('profile.edit') }}" class="sidebar-user" style="text-decoration:none;transition:background .15s;border-radius:10px;display:flex" title="Lihat Profil">
      <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
      <div style="overflow:hidden">
        <div class="user-name" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ Auth::user()->name }}</div>
        <div class="user-role">{{ Auth::user()->username ?? 'Administrator' }}</div>
      </div>
    </a>
    <div style="margin-top:10px;padding-top:10px;border-top:1px solid var(--border);text-align:center;font-size:0.65rem;color:var(--text4);letter-spacing:0.3px">
      Dibuat oleh <span style="color:var(--accent);font-weight:600">Afif Syaifullah</span>
    </div>
  </div>
</aside>

<div class="topbar">
  <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
  <div class="topbar-right">

    @php
      $totalWarning  = session('notif_warning_count', 0);
      $totalCritical = session('notif_critical_count', 0);
      $notifItems    = session('notif_items', collect());
      $bellLevel     = $totalCritical > 0 ? 'critical' : ($totalWarning > 0 ? 'warning' : 'safe');
    @endphp
    <div class="notif-wrap" id="notifWrap">
      <button class="notif-btn {{ $bellLevel }}" id="notifBtn" onclick="toggleNotif()">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
        @if($totalWarning > 0)
          <span class="notif-badge {{ $bellLevel }}">{{ $totalWarning }}</span>
        @endif
      </button>
      <div class="notif-dropdown" id="notifDropdown">
        <div class="notif-header">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
          Notifikasi MOU
        </div>
        <div class="notif-list">
          @if($totalWarning === 0)
            <div class="notif-empty">✓ Semua MOU dalam kondisi aman</div>
          @else
            @foreach($notifItems as $item)
              <div class="notif-item">
                <div class="notif-dot {{ $item['level'] }}"></div>
                <div>
                  <div class="notif-item-title">{{ $item['title'] }}</div>
                  <div class="notif-item-sub">
                    {{ $item['level'] === 'critical' ? '🔴 Sisa < 3 bulan' : '🟡 Sisa < 6 bulan' }}
                    — berakhir {{ $item['valid_until'] }}
                  </div>
                </div>
              </div>
            @endforeach
          @endif
        </div>
      </div>
    </div>

    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="logout-btn">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
        Logout
      </button>
    </form>
  </div>
</div>

<main class="main">
  <div class="content">
    @if(session('success'))
      <div class="alert alert-success fade-up">✓ {{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-error fade-up">✗ {{ session('error') }}</div>
    @endif
    @yield('content')
  </div>
</main>

<script>
function toggleNotif(){
  document.getElementById('notifDropdown').classList.toggle('open');
}
document.addEventListener('click',function(e){
  var w=document.getElementById('notifWrap');
  if(w&&!w.contains(e.target))document.getElementById('notifDropdown').classList.remove('open');
});
</script>
@stack('scripts')
</body>
</html>
