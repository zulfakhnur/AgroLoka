<style>
    :root { --hijau:#285C3A; --hijau-muda:#E5EDDF; --krem:#F5EEDC; --terang:#FFFCF4; --teks:#26392C; --ok:#4C8C4A; --warn:#E0A33A; --bad:#C65A3A; }
    * { box-sizing: border-box; }
    body { margin: 0; font-family: "Segoe UI", system-ui, sans-serif; background: var(--krem); color: var(--teks); }
    .tombol { display: inline-block; padding: 12px 24px; border: 0; border-radius: 10px; background: var(--hijau); color: #fff; font: inherit; font-weight: 700; text-decoration: none; cursor: pointer; }
    .tombol.kedua { background: #fff; color: var(--hijau); border: 2px solid var(--hijau); }
    .kartu { background: var(--terang); border-radius: 16px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
    .status { font-weight: 700; }
    .status.lulus { color: var(--ok); }
    .status.gagal { color: var(--bad); }
    .tengah { max-width: 640px; margin: 40px auto; padding: 0 16px; }
</style>
