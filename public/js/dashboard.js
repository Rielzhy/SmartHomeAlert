(() => {
  const cfg = document.currentScript.dataset;
  const csrf = document.querySelector('meta[name=csrf-token]').content;
  const $ = (id) => document.getElementById(id);
  const seen = new Set();
  let audio = null;
  let timer = null;

  // Semua teks dipasang lewat textContent agar nama alat tidak bisa menyisipkan HTML.
  const el = (tag, cls, text) => {
    const n = document.createElement(tag);
    if (cls) n.className = cls;
    if (text !== undefined) n.textContent = text;
    return n;
  };

  $('enable').addEventListener('click', async () => {
    audio = audio || new AudioContext();
    await audio.resume();
    if ('Notification' in window) await Notification.requestPermission().catch(() => {});
    $('enable').textContent = 'Suara aktif';
    beep();
  });

  function beep() {
    if (!audio) return;
    const osc = audio.createOscillator();
    const gain = audio.createGain();
    osc.type = 'square';
    osc.frequency.value = 880;
    gain.gain.value = 0.08;
    osc.connect(gain).connect(audio.destination);
    osc.start();
    osc.stop(audio.currentTime + 0.4);
  }

  function spark(values, limit) {
    const ns = 'http://www.w3.org/2000/svg';
    const svg = document.createElementNS(ns, 'svg');
    svg.setAttribute('class', 'spark');
    svg.setAttribute('viewBox', '0 0 100 40');
    svg.setAttribute('preserveAspectRatio', 'none');
    svg.setAttribute('aria-label', 'Grafik 30 pembacaan suhu terakhir');
    if (values.length < 2) return svg;
    const min = Math.min(...values) - 2;
    const max = Math.max(...values) + 2;
    const line = document.createElementNS(ns, 'polyline');
    line.setAttribute('points', values.map((v, i) =>
      `${(i / (values.length - 1)) * 100},${40 - ((v - min) / (max - min)) * 40}`).join(' '));
    line.setAttribute('fill', 'none');
    line.setAttribute('stroke', values.at(-1) >= limit ? '#c0262d' : '#1f4d43');
    line.setAttribute('stroke-width', '2');
    line.setAttribute('vector-effect', 'non-scaling-stroke');
    svg.append(line);
    return svg;
  }

  function alertCard(a) {
    const box = el('div', 'alert');
    box.append(el('strong', '', a.title), el('p', '', `${a.location}, ${a.time}. ${a.detail}`));
    const row = el('div', 'row');
    const call = el('a', 'btn bad', a.type === 'fire' ? 'Hubungi pemadam (113)' : 'Hubungi polisi (110)');
    call.href = a.type === 'fire' ? 'tel:113' : 'tel:110';
    row.append(call);
    [['safe', 'Tandai aman'], ['handled', 'Sudah ditangani']].forEach(([status, label]) => {
      const b = el('button', 'btn alt', label);
      b.type = 'button';
      b.onclick = async () => {
        b.disabled = true;
        try {
          const res = await fetch(`${cfg.resolve}/${a.id}`, {
            method: 'PATCH',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ status }),
          });
          if (!res.ok) throw new Error(res.status);
          load();
        } catch {
          b.disabled = false;
          b.textContent = 'Gagal, coba lagi';
        }
      };
      row.append(b);
    });
    box.append(row);
    return box;
  }

  function deviceCard(d) {
    const card = el('article', 'card');
    card.append(el('span', d.online ? 'badge' : 'badge off', d.online ? 'Online' : 'Offline'));
    card.append(el('h2', '', d.location), el('div', 'mute', d.name));
    card.append(el('div', d.temperature >= d.temp_threshold ? 'temp hot' : 'temp',
      d.temperature === null || d.temperature === undefined ? '–' : `${d.temperature}°C`));
    card.append(el('div', 'mute', `Batas alarm ${d.temp_threshold}°C · Jarak ${d.distance_cm ?? '–'} cm`));
    card.append(el('div', 'mute', `Deteksi gerakan: ${d.motion_armed ? 'aktif' : 'nonaktif'}`));
    card.append(el('div', 'mute', d.last_seen ? `Data terakhir ${d.last_seen}` : 'Belum pernah mengirim data'));
    card.append(spark(d.history, d.temp_threshold));
    return card;
  }

  function render({ devices, alerts }) {
    const status = $('status');
    const offline = devices.filter((d) => !d.online).length;
    if (alerts.length) {
      status.className = 'alert';
      status.textContent = `Bahaya: ${alerts.length} peringatan aktif`;
    } else if (!devices.length) {
      status.className = 'warn';
      status.replaceChildren('Belum ada alat. ');
      const link = el('a', '', 'Tambahkan alat');
      link.href = cfg.devices;
      status.append(link);
    } else if (offline) {
      status.className = 'warn';
      status.textContent = `${offline} alat offline, kondisinya tidak diketahui`;
    } else {
      status.className = 'safe';
      status.textContent = 'Status rumah aman';
    }

    $('alerts').replaceChildren(...alerts.map(alertCard));
    $('devices').replaceChildren(...devices.map(deviceCard));

    alerts.filter((a) => !seen.has(a.id)).forEach((a) => {
      seen.add(a.id);
      if ('Notification' in window && Notification.permission === 'granted') {
        try { new Notification(a.title, { body: `${a.location}: ${a.detail}` }); } catch { /* sebagian browser ponsel menolak */ }
      }
    });
    if (alerts.length) beep();
  }

  async function load() {
    clearTimeout(timer);
    try {
      const res = await fetch(cfg.url, { headers: { Accept: 'application/json' } });
      if (res.status === 401) return location.reload();
      if (!res.ok) throw new Error(res.status);
      render(await res.json());
    } catch {
      $('status').className = 'warn';
      $('status').textContent = 'Tidak bisa mengambil data. Mencoba lagi…';
    }
    clearTimeout(timer);
    timer = setTimeout(load, 3000);
  }

  load();
})();
