@extends('layouts.customer')
@section('page_title', 'Bantuan')
@section('content')
<style>
  .page-header{margin-bottom:24px;}
  .page-header h1{font-size:22px;font-weight:800;letter-spacing:-0.4px;}
  .page-header p{font-size:13px;color:var(--text-muted);margin-top:3px;}
  .help-grid{display:grid;grid-template-columns:1fr 320px;gap:20px;max-width:900px;}
  @media(max-width:900px){.help-grid{grid-template-columns:1fr;}}

  /* FAQ */
  .faq-card{background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow-sm);overflow:hidden;}
  .faq-header{padding:16px 20px;border-bottom:1.5px solid var(--border);font-size:13.5px;font-weight:700;background:var(--bg-base);display:flex;align-items:center;gap:7px;}
  .faq-item{border-bottom:1px solid var(--border);}
  .faq-item:last-child{border-bottom:none;}
  .faq-question{width:100%;display:flex;align-items:center;justify-content:space-between;padding:16px 20px;background:none;border:none;font-family:'Plus Jakarta Sans',sans-serif;font-size:13.5px;font-weight:700;color:var(--text-main);cursor:pointer;text-align:left;transition:background .15s;gap:12px;}
  .faq-question:hover{background:var(--bg-base);}
  .faq-question.open{color:var(--green-700);}
  .faq-arrow{flex-shrink:0;font-size:12px;transition:transform .2s;color:var(--text-muted);}
  .faq-question.open .faq-arrow{transform:rotate(180deg);color:var(--green-600);}
  .faq-answer{display:none;padding:0 20px 16px;font-size:13px;color:var(--text-muted);line-height:1.7;}
  .faq-answer.show{display:block;}

  /* Contact card */
  .contact-card{background:#fff;border:1.5px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow-sm);overflow:hidden;margin-bottom:16px;}
  .contact-header{padding:16px 20px;border-bottom:1.5px solid var(--border);font-size:13.5px;font-weight:700;background:var(--bg-base);display:flex;align-items:center;gap:7px;}
  .contact-item{display:flex;align-items:center;gap:14px;padding:14px 20px;border-bottom:1px solid var(--border);text-decoration:none;transition:background .15s;}
  .contact-item:last-child{border-bottom:none;}
  .contact-item:hover{background:#F5FDF8;}
  .contact-icon{width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;}
  .contact-label{font-size:13px;font-weight:700;color:var(--text-main);}
  .contact-sub{font-size:11.5px;color:var(--text-muted);margin-top:1px;}
  .contact-arrow{margin-left:auto;color:var(--text-muted);}

  /* Jam operasional */
  .ops-card{background:linear-gradient(135deg,var(--green-600),var(--green-800));border-radius:var(--radius);padding:20px;color:#fff;box-shadow:0 4px 20px rgba(22,163,74,.25);}
  .ops-title{font-size:13px;font-weight:700;opacity:.75;margin-bottom:10px;}
  .ops-row{display:flex;justify-content:space-between;margin-bottom:8px;font-size:13px;}
  .ops-row:last-child{margin-bottom:0;}
  .ops-day{opacity:.80;}
  .ops-time{font-weight:700;}

  .fade-in{opacity:0;transform:translateY(12px);animation:fadeUp .4s ease forwards;}
  @keyframes fadeUp{to{opacity:1;transform:translateY(0);}}
  .fade-in:nth-child(1){animation-delay:.04s} .fade-in:nth-child(2){animation-delay:.08s}
</style>

<div class="page-header fade-in">
  <h1>❓ Bantuan & FAQ</h1>
  <p>Temukan jawaban atas pertanyaan Anda atau hubungi kami</p>
</div>

<div class="help-grid">

  {{-- FAQ --}}
  <div class="faq-card fade-in">
    <div class="faq-header">💬 Pertanyaan Umum</div>

    @php
    $faqs = [
      ['q' => 'Bagaimana cara membuat pesanan kirim barang?',
       'a' => 'Klik menu "Kirim Barang" di sidebar, isi form lokasi penjemputan, tujuan, nama barang, dan nama penerima, lalu klik "Buat Pesanan". Resi akan otomatis dibuat dan driver akan segera ditugaskan.'],
      ['q' => 'Berapa lama proses pengiriman?',
       'a' => 'Waktu pengiriman tergantung jarak dan ketersediaan driver. Rata-rata 30–60 menit untuk jarak dalam kota. Anda bisa memantau status pesanan secara realtime melalui fitur Tracking.'],
      ['q' => 'Bagaimana cara melacak pesanan saya?',
       'a' => 'Buka menu "Tracking" lalu masukkan nomor resi yang Anda terima saat pesanan dibuat. Anda juga bisa klik tombol "Lacak" langsung dari halaman Pesanan Saya.'],
      ['q' => 'Apa saja metode pembayaran yang tersedia?',
       'a' => 'GoKirim mendukung pembayaran tunai (COD), transfer bank, QRIS, dan e-wallet. Pilih metode yang paling nyaman saat checkout.'],
      ['q' => 'Bagaimana jika saya ingin membatalkan pesanan?',
       'a' => 'Pesanan hanya bisa dibatalkan selama masih berstatus "Pending" (sebelum driver menerima). Hubungi CS kami untuk bantuan pembatalan.'],
      ['q' => 'Apakah ada asuransi untuk barang kiriman?',
       'a' => 'GoKirim menyediakan perlindungan dasar untuk semua pengiriman. Untuk barang bernilai tinggi, disarankan menggunakan layanan perlindungan premium yang tersedia saat checkout.'],
      ['q' => 'Bagaimana cara menggunakan kode voucher?',
       'a' => 'Masukkan kode voucher pada kolom yang tersedia di halaman konfirmasi pesanan. Diskon akan otomatis diterapkan jika kode valid dan memenuhi syarat minimum transaksi.'],
    ];
    @endphp

    @foreach($faqs as $i => $faq)
    <div class="faq-item">
      <button class="faq-question" onclick="toggleFaq({{ $i }})">
        {{ $faq['q'] }}
        <span class="faq-arrow" id="arrow-{{ $i }}">▼</span>
      </button>
      <div class="faq-answer" id="faq-{{ $i }}">{{ $faq['a'] }}</div>
    </div>
    @endforeach
  </div>

  {{-- RIGHT --}}
  <div>

    {{-- KONTAK --}}
    <div class="contact-card fade-in">
      <div class="contact-header">📞 Hubungi Kami</div>

      <a href="https://wa.me/6281234567890" target="_blank" class="contact-item">
        <div class="contact-icon" style="background:#DCFCE7">💬</div>
        <div>
          <div class="contact-label">WhatsApp</div>
          <div class="contact-sub">+62 812-3456-7890</div>
        </div>
        <span class="contact-arrow">›</span>
      </a>

      <a href="mailto:cs@gokirim.id" class="contact-item">
        <div class="contact-icon" style="background:#EFF6FF">📧</div>
        <div>
          <div class="contact-label">Email</div>
          <div class="contact-sub">cs@gokirim.id</div>
        </div>
        <span class="contact-arrow">›</span>
      </a>

      <a href="tel:+62211234567" class="contact-item">
        <div class="contact-icon" style="background:#FFF7ED">📞</div>
        <div>
          <div class="contact-label">Telepon</div>
          <div class="contact-sub">(021) 123-4567</div>
        </div>
        <span class="contact-arrow">›</span>
      </a>
    </div>

    {{-- JAM OPERASIONAL --}}
    <div class="ops-card fade-in">
      <div class="ops-title">🕐 Jam Operasional CS</div>
      <div class="ops-row"><span class="ops-day">Senin – Jumat</span><span class="ops-time">07.00 – 21.00</span></div>
      <div class="ops-row"><span class="ops-day">Sabtu</span><span class="ops-time">08.00 – 18.00</span></div>
      <div class="ops-row"><span class="ops-day">Minggu & Libur</span><span class="ops-time">09.00 – 15.00</span></div>
    </div>

  </div>

</div>

@section('scripts')
<script>
  function toggleFaq(i) {
    const answer = document.getElementById('faq-' + i);
    const arrow  = document.getElementById('arrow-' + i);
    const btn    = arrow.closest('.faq-question');
    const isOpen = answer.classList.contains('show');

    // tutup semua
    document.querySelectorAll('.faq-answer').forEach(el => el.classList.remove('show'));
    document.querySelectorAll('.faq-question').forEach(el => el.classList.remove('open'));

    if (!isOpen) {
      answer.classList.add('show');
      btn.classList.add('open');
    }
  }
</script>
@endsection

@endsection