<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
@extends('layouts.customer')

@section('page_title', 'Profil Saya')

@section('content')

<style>
  .page-header { margin-bottom: 24px; }
  .page-header h1 { font-size: 22px; font-weight: 800; letter-spacing: -0.4px; }
  .page-header p  { font-size: 13px; color: var(--text-muted); margin-top: 3px; }

  .profile-grid {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 20px;
    align-items: start;
  }
  @media(max-width:900px){ .profile-grid{ grid-template-columns: 1fr; } }

  /* ── CARD ── */
  .card {
    background: #fff;
    border: 1.5px solid var(--border);
    border-radius: var(--radius);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    margin-bottom: 16px;
  }
  .card-header {
    padding: 16px 20px;
    border-bottom: 1.5px solid var(--border);
    font-size: 13.5px; font-weight: 700;
    color: var(--text-main);
    display: flex; align-items: center; gap: 8px;
    background: var(--bg-base);
  }
  .card-body { padding: 22px; }

  /* ── AVATAR CARD ── */
  .avatar-card {
    background: linear-gradient(175deg, var(--green-700), var(--green-900));
    border-radius: var(--radius);
    padding: 28px 20px;
    text-align: center;
    position: relative;
    overflow: hidden;
    box-shadow: var(--shadow-md);
    margin-bottom: 16px;
  }
  .avatar-card::before {
    content: '';
    position: absolute; top: -40px; right: -40px;
    width: 130px; height: 130px; border-radius: 50%;
    background: rgba(255,255,255,0.05);
  }
  .avatar-circle-lg {
    width: 80px; height: 80px; border-radius: 50%;
    background: linear-gradient(135deg, var(--green-400, #4ADE80), var(--green-500));
    display: flex; align-items: center; justify-content: center;
    font-size: 32px; font-weight: 800; color: #fff;
    margin: 0 auto 14px;
    border: 3px solid rgba(255,255,255,0.25);
    box-shadow: 0 4px 16px rgba(0,0,0,0.20);
  }
  .avatar-name  { font-size: 16px; font-weight: 800; color: #fff; margin-bottom: 4px; }
  .avatar-email { font-size: 12px; color: rgba(255,255,255,0.60); margin-bottom: 12px; word-break: break-all; }
  .avatar-role  {
    display: inline-block;
    background: rgba(255,255,255,0.15);
    border: 1px solid rgba(255,255,255,0.25);
    color: #fff; font-size: 11.5px; font-weight: 700;
    padding: 4px 14px; border-radius: 100px;
  }

  /* ── STAT MINI ── */
  .stat-mini-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
  .stat-mini {
    background: var(--bg-base); border: 1.5px solid var(--border);
    border-radius: 12px; padding: 14px 12px; text-align: center;
  }
  .stat-mini-val   { font-size: 22px; font-weight: 800; color: var(--text-main); }
  .stat-mini-label { font-size: 11px; color: var(--text-muted); font-weight: 600; margin-top: 3px; }

  /* ── FORM ── */
  .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
  @media(max-width:600px){ .form-row{ grid-template-columns: 1fr; } }

  .form-group { margin-bottom: 16px; }
  .form-group:last-child { margin-bottom: 0; }

  .form-label {
    display: block; font-size: 11.5px; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.6px;
    color: var(--text-muted); margin-bottom: 7px;
  }
  .form-control {
    width: 100%; background: var(--bg-base);
    border: 1.5px solid var(--border); border-radius: 10px;
    padding: 11px 14px; font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 13.5px; color: var(--text-main); outline: none;
    transition: border-color .2s, box-shadow .2s;
  }
  .form-control::placeholder { color: #A3B9AC; }
  .form-control:focus {
    border-color: var(--green-500);
    box-shadow: 0 0 0 3px rgba(34,197,94,0.12);
    background: #fff;
  }
  .form-control:disabled {
    opacity: .6; cursor: not-allowed;
  }

  /* ── BUTTONS ── */
  .btn-save {
    display: inline-flex; align-items: center; gap: 7px;
    background: linear-gradient(135deg, var(--green-500), var(--green-700));
    color: #fff; font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 13.5px; font-weight: 700;
    padding: 11px 24px; border-radius: 10px; border: none; cursor: pointer;
    box-shadow: 0 4px 12px rgba(22,163,74,0.28);
    transition: transform .2s, box-shadow .2s;
  }
  .btn-save:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(22,163,74,.36); }

  .btn-danger {
    display: inline-flex; align-items: center; gap: 7px;
    background: #FEF2F2; color: #DC2626;
    border: 1.5px solid #FECACA;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 13.5px; font-weight: 700;
    padding: 10px 22px; border-radius: 10px; cursor: pointer;
    transition: background .15s;
  }
  .btn-danger:hover { background: #FEE2E2; }

  .btn-row { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-top: 20px; }

  /* ── ALERTS ── */
  .alert {
    border-radius: 10px; padding: 12px 16px; margin-bottom: 20px;
    font-size: 13px; font-weight: 600;
    display: flex; align-items: center; gap: 8px;
  }
  .alert-success { background: #F0FDF4; border: 1.5px solid var(--green-100); color: var(--green-700); }
  .alert-error   { background: #FEF2F2; border: 1.5px solid #FECACA; color: #DC2626; }

  /* ── DANGER ZONE ── */
  .danger-zone {
    border: 1.5px solid #FECACA;
    border-radius: var(--radius);
    background: #fff;
    overflow: hidden;
  }
  .danger-zone-header {
    padding: 14px 20px;
    background: #FEF2F2;
    border-bottom: 1.5px solid #FECACA;
    font-size: 13px; font-weight: 700; color: #DC2626;
    display: flex; align-items: center; gap: 7px;
  }
  .danger-zone-body { padding: 20px; }
  .danger-desc { font-size: 13px; color: var(--text-muted); margin-bottom: 16px; line-height: 1.6; }

  /* ── MODAL HAPUS AKUN ── */
  .modal-overlay {
    display: none; position: fixed; inset: 0;
    background: rgba(0,0,0,0.35); backdrop-filter: blur(3px);
    z-index: 999; align-items: center; justify-content: center;
  }
  .modal-overlay.active { display: flex; }
  .modal-box {
    background: #fff; border-radius: var(--radius);
    padding: 28px; width: 100%; max-width: 420px;
    box-shadow: var(--shadow-lg); animation: modalIn .25s ease;
    border: 1.5px solid var(--border);
  }
  @keyframes modalIn { from{opacity:0;transform:scale(.96) translateY(10px);} to{opacity:1;transform:scale(1) translateY(0);} }
  .modal-title { font-size: 16px; font-weight: 800; color: #DC2626; margin-bottom: 8px; }
  .modal-desc  { font-size: 13px; color: var(--text-muted); margin-bottom: 20px; line-height: 1.6; }
  .modal-footer { display: flex; justify-content: flex-end; gap: 10px; }
  .btn-cancel-modal { padding: 9px 18px; border-radius: 9px; border: 1.5px solid var(--border); background: var(--bg-base); font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 700; color: var(--text-muted); cursor: pointer; }

  .fade-in { opacity:0; transform:translateY(12px); animation: fadeUp .4s ease forwards; }
  @keyframes fadeUp { to { opacity:1; transform:translateY(0); } }
  .fade-in:nth-child(1){ animation-delay:.04s }
  .fade-in:nth-child(2){ animation-delay:.08s }
  .fade-in:nth-child(3){ animation-delay:.12s }
</style>


{{-- ALERTS --}}
@if(session('status') === 'profile-updated')
<div class="alert alert-success fade-in">✅ Profil berhasil diperbarui!</div>
@endif

@if(session('status') === 'password-updated')
<div class="alert alert-success fade-in">✅ Password berhasil diubah!</div>
@endif

@if($errors->any())
<div class="alert alert-error fade-in">❌ {{ $errors->first() }}</div>
@endif


<div class="page-header fade-in">
  <h1>👤 Profil Saya</h1>
  <p>Kelola informasi akun dan keamanan Anda</p>
</div>


<div class="profile-grid">

  {{-- ══ KOLOM KIRI ══ --}}
  <div>

    {{-- AVATAR CARD --}}
    <div class="avatar-card fade-in">
      <div class="avatar-circle-lg">
        {{ strtoupper(substr($user->name, 0, 1)) }}
      </div>
      <div class="avatar-name">{{ $user->name }}</div>
      <div class="avatar-email">{{ $user->email }}</div>
      <span class="avatar-role">
        @if($user->role === 'admin') 👑 Admin
        @elseif($user->role === 'driver') 🚚 Driver
        @else 🧑 Customer
        @endif
      </span>
    </div>

    {{-- STATISTIK MINI --}}
    @php
      $totalOrders   = \App\Models\Order::where('user_id', $user->id)->count();
      $selesaiOrders = \App\Models\Order::where('user_id', $user->id)->where('status','selesai')->count();
    @endphp
    <div class="card fade-in">
      <div class="card-header">📊 Ringkasan Akun</div>
      <div class="card-body">
        <div class="stat-mini-grid">
          <div class="stat-mini">
            <div class="stat-mini-val">{{ $totalOrders }}</div>
            <div class="stat-mini-label">Total Pesanan</div>
          </div>
          <div class="stat-mini">
            <div class="stat-mini-val">{{ $selesaiOrders }}</div>
            <div class="stat-mini-label">Selesai</div>
          </div>
          <div class="stat-mini">
            <div class="stat-mini-val">
              {{ $user->email_verified_at ? '✅' : '❌' }}
            </div>
            <div class="stat-mini-label">Verifikasi Email</div>
          </div>
          <div class="stat-mini">
            <div class="stat-mini-val" style="font-size:13px">
              {{ $user->created_at->format('M Y') }}
            </div>
            <div class="stat-mini-label">Bergabung</div>
          </div>
        </div>
      </div>
    </div>

  </div>


  {{-- ══ KOLOM KANAN ══ --}}
  <div>

    {{-- FORM INFO PROFIL --}}
    <div class="card fade-in">
      <div class="card-header">✏️ Informasi Profil</div>
      <div class="card-body">
        <form method="POST" action="{{ route('profile.update') }}">
          @csrf
          @method('PATCH')

          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Nama Lengkap</label>
              <input type="text" name="name" class="form-control"
                value="{{ old('name', $user->name) }}"
                placeholder="Nama lengkap Anda" required>
            </div>
            <div class="form-group">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control"
                value="{{ old('email', $user->email) }}"
                placeholder="email@example.com" required>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Role</label>
            <input type="text" class="form-control"
              value="{{ ucfirst($user->role ?? 'customer') }}"
              disabled>
          </div>

          @if($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
          <div style="background:#FFFBEB;border:1.5px solid #FDE68A;border-radius:10px;padding:12px 14px;font-size:12.5px;color:#D97706;margin-bottom:16px">
            ⚠️ Email Anda belum diverifikasi.
            <button form="" type="button"
              onclick="document.getElementById('verify-form').submit()"
              style="color:var(--green-600);font-weight:700;background:none;border:none;cursor:pointer;text-decoration:underline">
              Kirim ulang verifikasi
            </button>
          </div>
          <form id="verify-form" method="POST" action="{{ route('verification.send') }}">@csrf</form>
          @endif

          <div class="btn-row">
            <button type="submit" class="btn-save">💾 Simpan Perubahan</button>
          </div>

        </form>
      </div>
    </div>


    {{-- FORM GANTI PASSWORD --}}
    <div class="card fade-in">
      <div class="card-header">🔒 Ganti Password</div>
      <div class="card-body">
        <form method="POST" action="{{ route('password.update') }}">
          @csrf
          @method('PUT')

          <div class="form-group">
            <label class="form-label">Password Saat Ini</label>
            <input type="password" name="current_password" class="form-control"
              placeholder="Masukkan password saat ini"
              autocomplete="current-password">
            @error('current_password', 'updatePassword')
              <p style="color:#DC2626;font-size:12px;margin-top:5px">{{ $message }}</p>
            @enderror
          </div>

          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Password Baru</label>
              <input type="password" name="password" class="form-control"
                placeholder="Minimal 8 karakter"
                autocomplete="new-password">
              @error('password', 'updatePassword')
                <p style="color:#DC2626;font-size:12px;margin-top:5px">{{ $message }}</p>
              @enderror
            </div>
            <div class="form-group">
              <label class="form-label">Konfirmasi Password</label>
              <input type="password" name="password_confirmation" class="form-control"
                placeholder="Ulangi password baru"
                autocomplete="new-password">
            </div>
          </div>

          <div class="btn-row">
            <button type="submit" class="btn-save">🔑 Ubah Password</button>
          </div>

        </form>
      </div>
    </div>


    {{-- DANGER ZONE --}}
    <div class="danger-zone fade-in">
      <div class="danger-zone-header">⚠️ Zona Berbahaya</div>
      <div class="danger-zone-body">
        <p class="danger-desc">
          Setelah akun dihapus, semua data termasuk riwayat pesanan akan dihapus secara permanen
          dan tidak dapat dipulihkan. Pastikan Anda sudah yakin sebelum melanjutkan.
        </p>
        <button type="button" class="btn-danger" onclick="openDeleteModal()">
          🗑️ Hapus Akun Saya
        </button>
      </div>
    </div>

  </div>

</div>


{{-- MODAL HAPUS AKUN --}}
<div class="modal-overlay" id="deleteModal">
  <div class="modal-box">
    <div class="modal-title">🗑️ Hapus Akun?</div>
    <div class="modal-desc">
      Tindakan ini tidak dapat dibatalkan. Semua data Anda akan dihapus permanen.
      Masukkan password untuk konfirmasi.
    </div>

    <form method="POST" action="{{ route('profile.destroy') }}">
      @csrf
      @method('DELETE')

      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control"
          placeholder="Masukkan password Anda" required>
        @error('password', 'userDeletion')
          <p style="color:#DC2626;font-size:12px;margin-top:5px">{{ $message }}</p>
        @enderror
      </div>

      <div class="modal-footer">
        <button type="button" class="btn-cancel-modal" onclick="closeDeleteModal()">Batal</button>
        <button type="submit" class="btn-danger" style="border:none">🗑️ Ya, Hapus Akun</button>
      </div>

    </form>
  </div>
</div>


<script>
  function openDeleteModal() {
    document.getElementById('deleteModal').classList.add('active');
  }
  function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('active');
  }
  document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteModal();
  });
</script>

@endsection