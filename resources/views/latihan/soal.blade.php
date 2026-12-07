<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Latihan Soal: {{ $judul }} | AgroLoka</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=DM+Sans:wght@500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/latihan-soal.css') }}">
</head>
<body>
    <main class="stage" id="stage">
        <div class="bg"></div>
        <div class="glow"></div>
        <div class="particles" id="particles"></div>

        <a class="kembali" id="kembali" href="#" style="display:none">← Kembali ke materi</a>
        <div class="pill" id="pill"></div>

        <div class="m-in">
            <div class="m-react" id="maskotReact">
                <img src="{{ asset('img/latihan/maskot.png') }}" alt="Pak Tani, maskot AgroLoka">
            </div>
        </div>

        <section class="panel" id="panel" aria-live="polite"></section>
    </main>

    <script>
        window.AGROLOKA_SOAL = @json($payload, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE);
    </script>
    <script>
@verbatim
/* AgroLoka - mesin latihan soal (versi Laravel).
   Soal dikirim oleh Laravel lewat view latihan/soal.blade.php (window.AGROLOKA_SOAL). */
(function () {
  var HURUF = ['A', 'B', 'C', 'D', 'E'];
  var panel = document.getElementById('panel');
  var maskot = document.getElementById('maskotReact');
  var pill = document.getElementById('pill');

  /* tombol kembali: hanya muncul bila halaman ini dibuka dari halaman lain (mis. tombol "Mulai Belajar") */
  var bisaKembali = !!document.referrer && history.length > 1;
  function kembali(e) { if (e) e.preventDefault(); history.back(); }
  var tombolKembali = document.getElementById('kembali');
  if (bisaKembali) { tombolKembali.style.display = ''; tombolKembali.addEventListener('click', kembali); }

  var data, i, skor, step, terjawab, ketik = null;

  /* ---------- partikel daun ---------- */
  var pc = document.getElementById('particles');
  for (var k = 0; k < 12; k++) {
    var s = document.createElement('span');
    s.textContent = k % 3 ? '🍃' : '🌾';
    s.style.left = Math.random() * 100 + '%';
    s.style.setProperty('--dx', (Math.random() * 160 - 80) + 'px');
    s.style.animationDuration = (14 + Math.random() * 14) + 's';
    s.style.animationDelay = (-Math.random() * 20) + 's';
    s.style.fontSize = (14 + Math.random() * 14) + 'px';
    pc.appendChild(s);
  }

  /* ---------- util ---------- */
  function el(tag, cls, text) {
    var e = document.createElement(tag);
    if (cls) e.className = cls;
    if (text != null) e.textContent = text;
    return e;
  }
  function pop() { panel.classList.remove('pop'); void panel.offsetWidth; panel.classList.add('pop'); }
  function reaksi(cls) {
    maskot.classList.remove('hop', 'shake'); void maskot.offsetWidth; maskot.classList.add(cls);
  }
  /* efek mengetik; Enter saat mengetik = langsung selesai */
  function ketikkan(target, teks, selesai) {
    var n = 0, kec = Math.max(8, Math.min(22, 2000 / teks.length));
    target.textContent = '';
    var t = { done: false };
    t.finish = function () {
      if (t.done) return;
      t.done = true; clearInterval(t.timer);
      target.textContent = teks; ketik = null;
      if (selesai) selesai();
    };
    t.timer = setInterval(function () {
      n++; target.textContent = teks.slice(0, n);
      if (n >= teks.length) t.finish();
    }, kec);
    ketik = t;
  }
  var sentuh = !!(window.matchMedia && matchMedia('(pointer: coarse)').matches);
  function hint(teks, kedip) {
    var h = panel.querySelector('.hint');
    if (!h) return;
    if (sentuh) {
      teks = teks.replace('Tekan Enter untuk', 'Ketuk di sini untuk').replace(/Pilih jawabanmu \(.*\)/, 'Ketuk salah satu jawaban');
    }
    h.textContent = teks; h.classList.add('tampil');
    h.classList.toggle('kedip', !!kedip);
  }

  /* ---------- layar ---------- */
  function intro() {
    step = 'intro'; i = -1; skor = 0; pill.textContent = 'Materi ' + data.materi;
    panel.className = 'panel'; panel.innerHTML = '';
    var d = el('p', 'dialog'), h = el('div', 'hint');
    h.addEventListener('click', lanjut);
    panel.append(d, h); pop(); reaksi('hop');
    ketikkan(d, data.sapaan, function () { hint('Tekan Enter untuk melanjutkan...', true); });
  }

  function soal() {
    var q = data.soal[i];
    step = 'soal'; terjawab = false;
    pill.textContent = 'Soal ' + (i + 1) + ' / ' + data.soal.length;
    panel.className = 'panel'; panel.innerHTML = '';
    var t = el('h2', 'tanya'), ul = el('ul', 'opsi'), f = el('div', 'umpan'), h = el('div', 'hint');
    h.addEventListener('click', lanjut);
    q.pilihan.forEach(function (p, idx) {
      var li = el('li'), b = el('button', 'opt');
      b.type = 'button';
      var hr = el('span', 'huruf'); hr.appendChild(el('span', null, HURUF[idx]));
      b.append(hr, el('span', 'lbl', p));
      b.addEventListener('click', function () { jawab(idx); });
      li.appendChild(b); ul.appendChild(li);
    });
    panel.append(t, ul, f, h); pop();
    ketikkan(t, (i + 1) + '. ' + q.tanya, function () {
      ul.querySelectorAll('.opt').forEach(function (b, n) {
        b.style.animationDelay = (n * 90) + 'ms'; b.classList.add('tampil');
      });
      hint('Pilih jawabanmu (klik, atau tekan A–' + HURUF[q.pilihan.length - 1] + ')');
    });
  }

  function jawab(idx) {
    if (step !== 'soal' || terjawab) return;
    if (ketik) ketik.finish();
    var q = data.soal[i], opts = panel.querySelectorAll('.opt'), f = panel.querySelector('.umpan');
    if (!opts[0] || !opts[0].classList.contains('tampil')) return;
    terjawab = true;
    var benar = idx === q.jawaban;
    opts.forEach(function (b, n) {
      b.disabled = true; b.blur();
      if (n === q.jawaban) b.classList.add('benar');
      else if (n === idx) b.classList.add('salah');
      else b.classList.add('redup');
    });
    var pesan;
    if (benar) {
      skor++; reaksi('hop');
      pesan = 'Tepat sekali! Pengetahuanmu tentang lahan keren banget. 🌾 ' + q.pembahasan;
    } else {
      reaksi('shake');
      pesan = 'Wah, belum tepat. Jawaban yang benar adalah ' + HURUF[q.jawaban] + ' (' + q.pilihan[q.jawaban] + '). ' +
        q.pembahasan + ' Jangan menyerah, ayo coba lagi!';
    }
    f.classList.toggle('salah', !benar); f.classList.add('tampil');
    var akhir = i === data.soal.length - 1;
    ketikkan(f, pesan, function () {
      hint(akhir ? 'Tekan Enter untuk melihat nilai...' : 'Tekan Enter untuk melanjutkan...', true);
      var hh = panel.querySelector('.hint');
      if (hh) hh.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
    });
    f.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
  }

  function hasil() {
    step = 'hasil';
    var n = data.soal.length, pct = Math.round(skor / n * 100);
    pill.textContent = 'Selesai';
    var judul, pesan;
    if (pct >= 80) { judul = 'Luar biasa, Petani Hebat!'; pesan = pct === 100
      ? 'Kamu menguasai materi ini dengan sempurna. Pertahankan semangat belajarmu, karena lahan yang terlindungi lahir dari orang-orang yang peduli seperti kamu.'
      : 'Pemahamanmu sudah sangat baik. Tinggal sedikit lagi menuju sempurna, ulangi untuk melengkapinya.'; }
    else if (pct >= 60) { judul = 'Bagus, Petani Giat!'; pesan = 'Kamu sudah paham sebagian besar materi. Baca lagi pembahasan soal yang salah lalu coba ulang.'; }
    else { judul = 'Ayo semangat, Petani Muda!'; pesan = 'Tidak apa-apa, belajar butuh proses. Baca lagi materinya bersama Pak Tani, lalu coba lagi.'; }

    panel.className = 'panel hasil'; panel.innerHTML = '';
    var angka = el('div', 'skor-angka', '0/' + n), bar = el('i'), nilai = el('b', null, 'Nilai 0%');
    var info = el('div', 'skor-info');
    var b = el('div', 'bar'); b.appendChild(bar);
    info.append(nilai, b, el('small', null, skor + ' dari ' + n + ' jawaban benar'));
    var baris = el('div', 'skor-baris'); baris.append(angka, info);
    var aksi = el('div', 'aksi');
    var ulang = el('button', 'btn', 'Ulangi latihan'); ulang.type = 'button'; ulang.addEventListener('click', intro);
    aksi.append(ulang);
    if (bisaKembali) { var lain = el('button', 'btn putih', 'Kembali ke materi'); lain.type = 'button'; lain.addEventListener('click', kembali); aksi.append(lain); }
    var h = el('div', 'hint'); h.addEventListener('click', lanjut);
    panel.append(el('div', 'kecil', 'Latihan selesai'), el('h2', null, judul), baris, el('p', 'pesan', pesan), aksi, h);
    pop(); hint('Tekan Enter untuk mengulang...', true);
    reaksi(pct >= 60 ? 'hop' : 'shake');

    setTimeout(function () { bar.style.width = pct + '%'; }, 80);
    var t0 = performance.now();
    (function tick(now) {
      var p = Math.min(1, (now - t0) / 1400), e = 1 - Math.pow(1 - p, 3);
      angka.textContent = Math.round(skor * e) + '/' + n;
      nilai.textContent = 'Nilai ' + Math.round(pct * e) + '%';
      if (p < 1) requestAnimationFrame(tick);
    })(t0);
    if (pct >= 80) konfeti();
  }

  function konfeti() {
    for (var k = 0; k < 26; k++) {
      var s = el('span', null, k % 2 ? '🍃' : '🌾');
      s.style.cssText = 'position:absolute;top:-6%;left:' + Math.random() * 100 + '%;font-size:' + (18 + Math.random() * 18) +
        'px;pointer-events:none;transition:transform ' + (2.4 + Math.random() * 2) + 's ease-in,opacity 3s;z-index:9';
      document.getElementById('stage').appendChild(s);
      (function (s) {
        setTimeout(function () {
          s.style.transform = 'translate(' + (Math.random() * 200 - 100) + 'px,115vh) rotate(' + (Math.random() * 720) + 'deg)';
          s.style.opacity = '0';
        }, 30 + Math.random() * 600);
        setTimeout(function () { s.remove(); }, 5500);
      })(s);
    }
  }

  /* ---------- alur ---------- */
  function lanjut() {
    if (ketik) { ketik.finish(); return; }
    if (step === 'intro') { i = 0; soal(); }
    else if (step === 'soal' && terjawab) {
      if (i < data.soal.length - 1) { i++; soal(); } else hasil();
    } else if (step === 'hasil') intro();
  }

  /* di layar sentuh: ketuk bagian mana pun pada kotak dialog untuk lanjut */
  panel.addEventListener('click', function (e) {
    if (e.target.closest('button, a')) return;
    if (step === 'hasil' || (step === 'soal' && !terjawab && !ketik)) return;
    lanjut();
  });

  document.addEventListener('keydown', function (e) {
    if (!data) return;
    if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); lanjut(); return; }
    if (step === 'soal' && !terjawab) {
      var kunci = e.key.toLowerCase(), idx = 'abcde'.indexOf(kunci);
      if (idx < 0 && /^[1-5]$/.test(e.key)) idx = +e.key - 1;
      if (idx >= 0 && idx < data.soal[i].pilihan.length) jawab(idx);
    }
  });

  /* ---------- mulai ----------
     Soal dikirim oleh Laravel lewat view (window.AGROLOKA_SOAL). */
  if (window.AGROLOKA_SOAL && window.AGROLOKA_SOAL.soal && window.AGROLOKA_SOAL.soal.length) {
    data = window.AGROLOKA_SOAL;
    intro();
  } else {
    panel.className = 'panel';
    panel.innerHTML = '';
    panel.append(el('p', 'dialog', 'Ups, soal untuk materi ini belum tersedia.'));
    pop();
  }
})();
@endverbatim
    </script>
</body>
</html>