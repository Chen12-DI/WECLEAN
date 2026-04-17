<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>FreshCare Laundry — Modern & Bersih</title>
<meta name="description" content="FreshCare Laundry — Jemput & Antar. Layanan profesional, cepat, dan wangi." />

<style>
:root{
  --bg:#f3f7fb;
  --card:#ffffff;
  --muted:#667085;
  --accent:#0ea5a4;
  --accent-2:#0284c7;
  --success:#16a34a;
  --glass: rgba(255,255,255,0.6);
  --radius:14px;
  --shadow: 0 8px 28px rgba(15,23,42,0.08);
  --maxW:1200px;
  --container-pad:24px;
  --text:#06202a;
}
*{box-sizing:border-box}
html,body{height:100%}
body{
  margin:0;
  font-family:Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
  background:var(--bg);
  color:var(--text);
  -webkit-font-smoothing:antialiased;
  -moz-osx-font-smoothing:grayscale;
  line-height:1.45;
}
.wrap{max-width:var(--maxW); margin:0 auto; padding:var(--container-pad)}
header{
  position:sticky; top:0; z-index:60;
  backdrop-filter: blur(6px);
  background: rgba(255,255,255,0.85);
  box-shadow: 0 4px 16px rgba(2,6,23,0.04);
}
.nav {display:flex; align-items:center; justify-content:space-between; gap:16px; padding:14px var(--container-pad)}
.brand {display:flex; align-items:center; gap:12px; text-decoration:none; color:inherit}
.logo {
  width:46px;height:46px;border-radius:10px;
  display:grid;place-items:center;color:white;font-weight:800;
  background:linear-gradient(135deg,var(--accent),var(--accent-2));
  box-shadow: 0 8px 20px rgba(2,6,23,0.08);
}
nav .links{display:flex; gap:18px; align-items:center}
nav .links a{color:var(--muted); text-decoration:none; font-weight:600; padding:8px;border-radius:8px}
nav .links a:hover, nav .links a:focus{color:var(--accent-2); outline:none}
.nav .cta{background:linear-gradient(90deg,var(--accent),var(--accent-2)); color:white; padding:10px 14px; border-radius:12px; text-decoration:none; font-weight:700}
.hero {display:grid; grid-template-columns: 1fr 420px; gap:32px; align-items:center; padding:44px var(--container-pad)}
.eyebrow{display:inline-block; font-weight:700; font-size:13px; padding:6px 10px; border-radius:999px;
background:linear-gradient(90deg,var(--accent),var(--accent-2)); color:white;}
h1{font-size:38px; margin:18px 0 8px; line-height:1.03}
p.lead{color:var(--muted); margin-bottom:16px; max-width:680px}
.hero-buttons{display:flex; gap:12px; align-items:center}
.btn-primary{background:linear-gradient(90deg,var(--accent),var(--accent-2)); color:white; padding:12px 18px; border-radius:12px; text-decoration:none; font-weight:700; cursor:pointer; border:none}
.btn-ghost{background:transparent; border:1px solid rgba(2,6,23,0.06); padding:10px 14px; border-radius:10px; color:var(--muted); cursor:pointer}
.mockup-card{background:var(--card); border-radius:18px; padding:12px; box-shadow:var(--shadow); display:flex; flex-direction:column; align-items:center; gap:12px}
.mockup-img{width:100%; height:520px; background-position:center; background-size:cover; border-radius:12px; overflow:hidden; display:block}
.mockup-caption{width:100%; display:flex; justify-content:space-between; align-items:center; gap:8px}
section.services{padding:18px var(--container-pad) 48px}
.section-title{font-size:24px; font-weight:800; margin-bottom:8px}
.section-sub{color:var(--muted); margin-bottom:18px}
.grid {display:grid; grid-template-columns:repeat(3,1fr); gap:18px}
.service-card{background:var(--card); padding:18px; border-radius:14px; box-shadow:var(--shadow); display:flex; flex-direction:column; gap:12px; min-height:170px}
.service-top{display:flex; gap:12px; align-items:center}
.icon{width:52px;height:52px;border-radius:12px;background:linear-gradient(180deg, rgba(2,6,23,0.02), rgba(2,6,23,0.02)); display:grid; place-items:center; font-size:22px}
.service-name{font-weight:800}
.service-desc{color:var(--muted); font-size:14px}
.service-actions{margin-top:auto; display:flex; gap:8px; justify-content:flex-end}
.pricing-row{display:flex; gap:18px; margin-top:18px; flex-wrap:wrap}
.price-card{flex:1; min-width:220px; background:var(--card); padding:16px; border-radius:12px; box-shadow:var(--shadow)}
.price-card h4{margin:0 0 6px}
.price-amount{font-weight:900; color:var(--success); margin-top:8px}
.testi-wrap{display:flex; gap:12px; align-items:flex-start; margin-top:18px}
.testi-track{display:flex; gap:12px; overflow:hidden; width:100%}
.testi{min-width:320px; max-width:520px; background:var(--card); padding:16px; border-radius:12px; box-shadow:var(--shadow)}
.testi p{color:var(--muted); margin:0}
.dots{display:flex; gap:8px; align-items:center; margin-left:auto}
.order-wrap{display:flex; gap:24px; margin-top:22px; align-items:flex-start; flex-wrap:wrap}
.form-card{flex:1; min-width:320px; background:var(--card); padding:18px; border-radius:12px; box-shadow:var(--shadow)}
.aside-card{width:320px; min-width:260px; background:var(--card); padding:18px; border-radius:12px; box-shadow:var(--shadow)}
label{display:block; font-weight:700; margin-top:10px; font-size:14px}
input, select, textarea{width:100%; padding:12px; margin-top:8px; border-radius:10px; border:1px solid rgba(2,6,23,0.06); font-size:14px}
textarea{min-height:96px; resize:vertical}
.btn-wide{display:block; width:100%; padding:12px; margin-top:14px; border-radius:10px; font-weight:800; border:none; color:white; background:linear-gradient(90deg,var(--accent),var(--accent-2)); cursor:pointer}
.btn-outline{background:transparent; border:1px solid rgba(2,6,23,0.06); color:var(--muted); padding:10px 12px; border-radius:10px; cursor:pointer}
.toast{position:fixed; right:20px; bottom:86px; z-index:90; padding:12px 14px; border-radius:10px; background:#0f172a; color:white; display:none}
footer{padding:28px var(--container-pad); text-align:center; color:var(--muted); margin-top:28px}
.modal{position:fixed; inset:0; display:none; align-items:center; justify-content:center; background:rgba(2,6,23,0.45); z-index:120}
.modal.open{display:flex}
.modal-card{width:92%; max-width:700px; background:var(--card); padding:18px; border-radius:12px; box-shadow:var(--shadow)}
@media (max-width:1000px){
  .hero{grid-template-columns:1fr; padding-top:28px}
  .mockup-img{height:360px}
  .grid{grid-template-columns:repeat(2,1fr)}
}
@media (max-width:640px){
  .grid{grid-template-columns:1fr}
  .pricing-row{flex-direction:column}
  .order-wrap{flex-direction:column}
  .testi {min-width:100%}
  .hero {padding:28px 16px}
  .wrap {padding:12px}
}
:focus{outline:2px solid rgba(2,6,23,0.06); outline-offset:2px}
</style>
</head>
<body>

<!-- NAV -->
<header>
  <div class="wrap nav" role="navigation" aria-label="Main navigation">
    <a class="brand" href="#hero" aria-label="FreshCare Home">
      <div class="logo" aria-hidden="true">FC</div>
      <div>
        <div style="font-weight:800">FreshCare</div>
        <div style="font-size:12px;color:var(--muted)">Laundry • Jemput & Antar</div>
      </div>
    </a>
    <div class="links" role="menu" aria-hidden="false">
      <a href="#services">Layanan</a>
      <a href="#pricing">Harga</a>
      <a href="#testimonials">Testimoni</a>
      <a href="#order" class="cta">Pesan</a>
    </div>
  </div>
</header>

<!-- HERO -->
<main id="hero" class="hero" aria-labelledby="heroTitle">
  <div class="wrap" style="padding-left:0; padding-right:0">
    <div>
      <span class="eyebrow">Jemput & Antar • Gratis area terpilih</span>
      <h1 id="heroTitle">Laundry cepat, wangi, & rapi — tanpa repot.</h1>
      <p class="lead">Kami jemput pakaian Anda, gunakan deterjen ramah kain, dan kembalikan wangi serta rapi. Pilih layanan regular, setrika, kilat, atau perawatan khusus.</p>
      <div class="hero-buttons" style="margin-bottom:18px">
        <button class="btn-primary" onclick="scrollToOrder()">Pesan Sekarang</button>
        <a class="btn-ghost" href="#services">Lihat Layanan</a>
      </div>
    </div>
  </div>
  <div class="wrap" style="padding-left:0; padding-right:0; display:flex; justify-content:center; align-items:center">
    <div class="mockup-card" role="img" aria-label="Sample laundry preview">
      <div class="mockup-img" style="background-image:url('https://images.unsplash.com/photo-1591017435918-0c0b3b9b0e34?q=80&w=1400&auto=format&fit=crop');"></div>
      <div class="mockup-caption">
        <div style="font-weight:800">FreshCare</div>
        <div style="color:var(--muted); font-size:13px">Cepat • Aman • Wangi</div>
      </div>
    </div>
  </div>
</main>

<!-- SERVICES -->
<section id="services" class="services" aria-labelledby="servicesTitle">
  <div class="wrap">
    <h3 id="servicesTitle" class="section-title">Layanan Kami</h3>
    <p class="section-sub">Pilihan layanan mulai dari paket ekonomis hingga perawatan premium.</p>
    <div class="grid" role="list">
      <article class="service-card" role="listitem" aria-labelledby="s1">
        <div class="service-top">
          <div class="icon">👕</div>
          <div>
            <div id="s1" class="service-name">Cuci Lipat</div>
            <div class="service-desc">Cuci, kering, dan lipat rapi. Efisien & ekonomis.</div>
          </div>
        </div>
        <div class="service-actions">
          <button class="btn-outline" onclick="openModal('Cuci Lipat','Rp 7.000 / kg — Cuci & lipat rapi. Estimasi 24–48 jam')">Detail</button>
        </div>
      </article>

      <article class="service-card" role="listitem" aria-labelledby="s2">
        <div class="service-top">
          <div class="icon">🧺</div>
          <div>
            <div id="s2" class="service-name">Cuci + Setrika</div>
            <div class="service-desc">Pakaian rapi dan harum, siap pakai.</div>
          </div>
        </div>
        <div class="service-actions">
          <button class="btn-outline" onclick="openModal('Cuci + Setrika','Rp 10.000 / kg — Termasuk pewangi pilihan, estimasi 24 jam')">Detail</button>
        </div>
      </article>

      <article class="service-card" role="listitem" aria-labelledby="s3">
        <div class="service-top">
          <div class="icon">⚡</div>
          <div>
            <div id="s3" class="service-name">Laundry Kilat</div>
            <div class="service-desc">Selesai dalam 5 jam (ketentuan berlaku).</div>
          </div>
        </div>
        <div class="service-actions">
          <button class="btn-outline" onclick="openModal('Laundry Kilat','Rp 20.000 / kg — Layanan express 5 jam')">Detail</button>
        </div>
      </article>

      <article class="service-card" role="listitem" aria-labelledby="s4">
        <div class="service-top">
          <div class="icon">🌸</div>
          <div>
            <div id="s4" class="service-name">Dry Cleaning</div>
            <div class="service-desc">Perawatan bahan halus: jas, gaun, dan kain premium.</div>
          </div>
        </div>
        <div class="service-actions">
          <button class="btn-outline" onclick="openModal('Dry Cleaning','Mulai Rp 35.000 — Harga per item sesuai material')">Detail</button>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- ORDER -->
<section id="order" style="padding:18px 0 40px">
  <div class="wrap">
    <h3 class="section-title">Form Pemesanan</h3>
    <p class="section-sub">Isi form lalu submit, pesanan akan divalidasi oleh admin.</p>

    <div class="order-wrap">
      <div class="form-card" role="form" aria-label="Order form">
        <label for="name">Nama Lengkap</label>
        <input id="name" type="text" placeholder="Nama kamu" required>

        <label for="phone">Nomor HP</label>
        <input id="phone" type="tel" placeholder="62xxxxxxxxxx" required>

        <label for="address">Alamat Jemput</label>
        <input id="address" type="text" placeholder="Jl. Contoh No. 1">

        <label for="service">Pilih Layanan</label>
        <select id="service">
          <option value="">— Pilih layanan —</option>
          <option value="Cuci Lipat">Cuci Lipat</option>
          <option value="Cuci + Setrika">Cuci + Setrika</option>
          <option value="Laundry Kilat">Laundry Kilat</option>
          <option value="Dry Cleaning">Dry Cleaning</option>
        </select>

        <label for="note">Catatan / Noda (opsional)</label>
        <textarea id="note" placeholder="Contoh: noda minyak di kerah"></textarea>

        <button class="btn-wide" onclick="submitOrder()">Kirim Pesanan</button>
        <button class="btn-outline" onclick="saveDraft()" type="button">Simpan Draft</button>
      </div>

      <aside class="aside-card" aria-labelledby="whyTitle">
        <h4 id="whyTitle" style="margin:0 0 8px">Kenapa pilih FreshCare?</h4>
        <ul style="color:var(--muted); margin-top:8px">
          <li>Produk ramah kain & pewangi premium</li>
          <li>Driver berpengalaman & pengecekan kualitas</li>
          <li>Proses konfirmasi cepat oleh admin</li>
        </ul>
      </aside>
    </div>
  </div>
</section>

<!-- TOAST -->
<div id="toast" class="toast" role="status" aria-live="polite">Pesanan disiapkan…</div>

<!-- MODAL -->
<div id="modal" class="modal" role="dialog" aria-modal="true" aria-hidden="true">
  <div class="modal-card" role="document">
    <div style="display:flex; justify-content:space-between; align-items:center">
      <strong id="modalTitle">Judul</strong>
      <button aria-label="Tutup" onclick="closeModal()" style="border:none;background:transparent;font-size:20px;cursor:pointer">✕</button>
    </div>
    <div id="modalContent" style="color:var(--muted); margin-top:12px"></div>
  </div>
</div>

<!-- FOOTER -->
<footer>
  <div class
