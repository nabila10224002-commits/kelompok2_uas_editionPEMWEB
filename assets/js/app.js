document.querySelectorAll('.filter button').forEach(b => b.onclick = () => {
  document.querySelectorAll('.filter button').forEach(x => x.classList.toggle('on', x === b));
  document.querySelectorAll('.gaya').forEach(c => c.hidden = b.dataset.f !== 'Semua' && c.dataset.k !== b.dataset.f);
});
document.querySelectorAll('.bahaya').forEach(b => b.onclick = () => confirm('Yakin hapus data ini?'));
const slot = document.getElementById('slot');
if (slot) {
  const barber = document.getElementById('barber'), tgl = document.getElementById('tanggal');
  barber.onchange = tgl.onchange = async () => {
    if (!tgl.value) return;
    try {
      const d = await (await fetch(`router.php?r=slot&barber=${barber.value}&tanggal=${tgl.value}`)).json();
      slot.textContent = d.length
        ? 'Terisi: ' + d.map(x => `${x.jam} (${x.durasi} mnt + jeda ${slot.dataset.jeda} mnt)`).join(', ')
        : 'Belum ada jadwal terisi pada tanggal ini.';
    } catch { slot.textContent = 'Jadwal gagal dimuat. Muat ulang halaman.'; }
  };
}
