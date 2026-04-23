<x-guest-layout>

<style>
  .gk-field { margin-bottom: 18px; }
  .gk-label {
    display: block; font-size: 12.5px; font-weight: 600;
    color: #374151; letter-spacing: 0.3px; margin-bottom: 7px;
  }
  .gk-input-wrap { position: relative; }
  .gk-input-icon {
    position: absolute; left: 14px; top: 50%;
    transform: translateY(-50%); font-size: 16px; pointer-events: none; opacity: .5;
  }
  .gk-input {
    width: 100%; background: #F9FAFB; border: 1.5px solid #E5E7EB;
    border-radius: 12px; padding: 13px 16px 13px 44px;
    font-family: 'DM Sans', sans-serif; font-size: 14.5px; color: #111827;
    outline: none; transition: border-color .2s, box-shadow .2s, background .2s;
  }
  .gk-input::placeholder { color: #9CA3AF; }
  .gk-input:focus {
    background: #fff; border-color: #22C55E;
    box-shadow: 0 0 0 3.5px rgba(34,197,94,0.13);
  }
  .gk-pwd-toggle {
    position: absolute; right: 14px; top: 50%;
    transform: translateY(-50%); background: none; border: none;
    cursor: pointer; font-size: 16px; opacity: .5;
    transition: opacity .2s; padding: 0; line-height: 1;
  }
  .gk-pwd-toggle:hover { opacity: .85; }
  .gk-error {
    font-size: 12px; color: #EF4444; margin-top: 5px;
    display: flex; align-items: center; gap: 4px;
  }

  /* role cards */
  .role-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
  .role-card { position: relative; cursor: pointer; }
  .role-card input[type="radio"] { position: absolute; opacity: 0; width: 0; height: 0; }
  .role-card-inner {
    border: 1.5px solid #E5E7EB; border-radius: 12px;
    padding: 14px 12px; text-align: center; background: #F9FAFB;
    transition: border-color .2s, background .2s, box-shadow .2s;
    user-select: none;
  }
  .role-card input[type="radio"]:checked + .role-card-inner {
    border-color: #22C55E; background: #F0FDF4;
    box-shadow: 0 0 0 3px rgba(34,197,94,0.12);
  }
  .role-card-icon { font-size: 26px; margin-bottom: 6px; }
  .role-card-title { font-size: 13px; font-weight: 700; color: #111827; }
  .role-card-desc  { font-size: 11px; color: #6B7280; margin-top: 2px; } /* ✅ gelap */

  /* password strength */
  .pwd-strength { margin-top: 8px; }
  .pwd-strength-bar { height: 3px; border-radius: 4px; background: #E5E7EB; overflow: hidden; margin-bottom: 4px; }
  .pwd-strength-fill { height: 100%; border-radius: 4px; width: 0; transition: width .3s, background .3s; }
  .pwd-strength-text { font-size: 11.5px; color: #6B7280; font-weight: 600; } /* ✅ gelap */

  .gk-btn {
    width: 100%; background: linear-gradient(135deg, #22C55E 0%, #15803D 100%);
    color: #fff; font-family: 'DM Sans', sans-serif; font-size: 15px; font-weight: 700;
    padding: 15px; border: none; border-radius: 13px; cursor: pointer;
    box-shadow: 0 6px 24px rgba(34,197,94,0.35);
    display: flex; align-items: center; justify-content: center; gap: 9px;
    transition: transform .2s, box-shadow .2s; position: relative; overflow: hidden;
  }
  .gk-btn::after {
    content: ''; position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(255,255,255,.18), transparent);
    opacity: 0; transition: opacity .2s;
  }
  .gk-btn:hover { transform: translateY(-2px); box-shadow: 0 10px 32px rgba(34,197,94,.42); }
  .gk-btn:hover::after { opacity: 1; }
  .gk-btn:active { transform: translateY(0); }
  .gk-arrow { font-size: 18px; transition: transform .2s; display: inline-block; }
  .gk-btn:hover .gk-arrow { transform: translateX(5px); }

  .gk-divider { display: flex; align-items: center; gap: 12px; margin: 22px 0 14px; }
  .gk-divider-line { flex: 1; height: 1px; background: #E5E7EB; }
  .gk-divider-text { font-size: 12px; color: #6B7280; white-space: nowrap; } /* ✅ gelap */
  .gk-login-hint { text-align: center; font-size: 13.5px; color: #4B5563; } /* ✅ gelap */
  .gk-login-hint a { color: #16A34A; font-weight: 700; text-decoration: none; transition: color .2s; }
  .gk-login-hint a:hover { color: #15803D; }
</style>

<form method="POST" action="{{ route('register') }}">
  @csrf

  <!-- Nama -->
  <div class="gk-field">
    <label class="gk-label" for="name">Nama Lengkap</label>
    <div class="gk-input-wrap">
      <span class="gk-input-icon">👤</span>
      <input id="name" name="name" type="text" class="gk-input"
        value="{{ old('name') }}" placeholder="Masukkan nama lengkap"
        required autocomplete="name" />
    </div>
    @if ($errors->has('name'))
      <div class="gk-error">⚠️ {{ $errors->first('name') }}</div>
    @endif
  </div>

  <!-- Email -->
  <div class="gk-field">
    <label class="gk-label" for="email">Alamat Email</label>
    <div class="gk-input-wrap">
      <span class="gk-input-icon">✉️</span>
      <input id="email" name="email" type="email" class="gk-input"
        value="{{ old('email') }}" placeholder="nama@email.com"
        required autocomplete="email" />
    </div>
    @if ($errors->has('email'))
      <div class="gk-error">⚠️ {{ $errors->first('email') }}</div>
    @endif
  </div>

  <!-- Role -->
  <div class="gk-field">
    <label class="gk-label">Daftar Sebagai</label>
    <div class="role-grid">
      <label class="role-card">
        <input type="radio" name="role" value="customer" {{ old('role') === 'customer' ? 'checked' : '' }} required>
        <div class="role-card-inner">
          <div class="role-card-icon">🛍️</div>
          <div class="role-card-title">Customer</div>
          <div class="role-card-desc">Pesan pengiriman</div>
        </div>
      </label>
      <label class="role-card">
        <input type="radio" name="role" value="driver" {{ old('role') === 'driver' ? 'checked' : '' }}>
        <div class="role-card-inner">
          <div class="role-card-icon">🚚</div>
          <div class="role-card-title">Driver</div>
          <div class="role-card-desc">Antar paket</div>
        </div>
      </label>
    </div>
    @if ($errors->has('role'))
      <div class="gk-error" style="margin-top:8px">⚠️ {{ $errors->first('role') }}</div>
    @endif
  </div>

  <!-- Password -->
  <div class="gk-field">
    <label class="gk-label" for="password">Password</label>
    <div class="gk-input-wrap">
      <span class="gk-input-icon">🔒</span>
      <input id="password" name="password" type="password" class="gk-input"
        placeholder="Minimal 8 karakter" required autocomplete="new-password"
        oninput="checkStrength(this.value)" />
      <button type="button" class="gk-pwd-toggle" id="pwdToggle1" onclick="togglePwd('password','pwdToggle1')">👁️</button>
    </div>
    <div class="pwd-strength">
      <div class="pwd-strength-bar"><div class="pwd-strength-fill" id="strengthFill"></div></div>
      <div class="pwd-strength-text" id="strengthText"></div>
    </div>
    @if ($errors->has('password'))
      <div class="gk-error">⚠️ {{ $errors->first('password') }}</div>
    @endif
  </div>

  <!-- Konfirmasi Password -->
  <div class="gk-field">
    <label class="gk-label" for="password_confirmation">Konfirmasi Password</label>
    <div class="gk-input-wrap">
      <span class="gk-input-icon">🔑</span>
      <input id="password_confirmation" name="password_confirmation" type="password" class="gk-input"
        placeholder="Ulangi password" required autocomplete="new-password" />
      <button type="button" class="gk-pwd-toggle" id="pwdToggle2" onclick="togglePwd('password_confirmation','pwdToggle2')">👁️</button>
    </div>
    @if ($errors->has('password_confirmation'))
      <div class="gk-error">⚠️ {{ $errors->first('password_confirmation') }}</div>
    @endif
  </div>

  <button type="submit" class="gk-btn">
    <span>Buat Akun</span>
    <span class="gk-arrow">→</span>
  </button>
</form>

<div class="gk-divider">
  <div class="gk-divider-line"></div>
  <span class="gk-divider-text">Sudah punya akun?</span>
  <div class="gk-divider-line"></div>
</div>
<div class="gk-login-hint">
  <a href="{{ route('login') }}">Masuk di sini</a>
</div>

<script>
  function togglePwd(inputId, btnId) {
    const input = document.getElementById(inputId);
    const btn   = document.getElementById(btnId);
    input.type  = input.type === 'password' ? 'text' : 'password';
    btn.textContent = input.type === 'text' ? '🙈' : '👁️';
  }

  function checkStrength(val) {
    const fill = document.getElementById('strengthFill');
    const text = document.getElementById('strengthText');
    if (!val) { fill.style.width = '0'; text.textContent = ''; return; }
    let score = 0;
    if (val.length >= 8)           score++;
    if (/[A-Z]/.test(val))         score++;
    if (/[0-9]/.test(val))         score++;
    if (/[^A-Za-z0-9]/.test(val))  score++;
    const levels = [
      { w: '25%',  color: '#EF4444', label: 'Lemah' },
      { w: '50%',  color: '#F59E0B', label: 'Cukup' },
      { w: '75%',  color: '#3B82F6', label: 'Kuat' },
      { w: '100%', color: '#22C55E', label: 'Sangat Kuat' },
    ];
    const l = levels[score - 1] || levels[0];
    fill.style.width      = l.w;
    fill.style.background = l.color;
    text.textContent      = l.label;
    text.style.color      = l.color;
  }
</script>

</x-guest-layout>