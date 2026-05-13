// tanggal realtime
const hariIni = new Date();

const opsiTanggal = {
  weekday: "long",
  day: "numeric",
  month: "long",
  year: "numeric",
};

document.getElementById("tanggalHari").innerText = hariIni.toLocaleDateString("id-ID", opsiTanggal);
// ===============================
// DASHBOARD DATA DINAMIS
// ===============================

function seededRandom(seed) {
  let x = Math.sin(seed) * 10000;
  return x - Math.floor(x);
}

// format tanggal indonesia
function formatTanggal(date) {
  return date.toLocaleDateString("id-ID", {
    day: "2-digit",
    month: "long",
    year: "numeric",
  });
}

// ambil seed dari hari ini
const today = new Date();
const seed = today.getDate() + today.getMonth() * 30 + today.getFullYear();

// ===============================
// GENERATE DATA HARI INI
// ===============================
const levelAir = (1027 + seededRandom(seed) * 3).toFixed(3);
const curahHujan = (5 + seededRandom(seed + 1) * 25).toFixed(1);
const suhu = (19 + seededRandom(seed + 2) * 8).toFixed(1);
const kelembaban = Math.floor(65 + seededRandom(seed + 3) * 25);

// tampilkan ke card
document.getElementById("levelAir").innerText = levelAir;
document.getElementById("curahHujan").innerText = curahHujan;
document.getElementById("suhu").innerText = suhu;
document.getElementById("kelembaban").innerText = kelembaban;

// ===============================
// DATA 7 HARI TERAKHIR
// ===============================
const historyData = [];

for (let i = 6; i >= 0; i--) {
  const d = new Date();
  d.setDate(today.getDate() - i);

  const localSeed = seed - i;

  const debit = +(1.5 + seededRandom(localSeed) * 1.2).toFixed(2);
  historyData.push({
    tanggal: d,
    debit: debit,
  });
}

// isi tabel
const tbody = document.getElementById("historyTable");
tbody.innerHTML = "";

for (let i = 0; i < historyData.length; i++) {
  let perubahan = "-";
  let color = "text-secondary";

  if (i > 0) {
    const prev = historyData[i - 1].debit;
    const now = historyData[i].debit;

    const diff = (now - prev).toFixed(2);
    const persen = ((diff / prev) * 100).toFixed(1);

    if (diff >= 0) {
      perubahan = `▲ +${diff} (${persen}%)`;
      color = "text-success";
    } else {
      perubahan = `▼ ${diff} (${persen}%)`;
      color = "text-danger";
    }
  }

  tbody.innerHTML += `
    <tr>
      <td>${formatTanggal(historyData[i].tanggal)}</td>
      <td>${historyData[i].debit} m³/dt</td>
      <td class="${color} fw-bold">${perubahan}</td>
    </tr>
  `;
}

// ===============================
// CHART
// ===============================
const labels = historyData.map((d) =>
  d.tanggal.toLocaleDateString("id-ID", {
    day: "2-digit",
    month: "short",
  }),
);

const values = historyData.map((d) => d.debit);

new Chart(document.getElementById("myAreaChart"), {
  type: "line",
  data: {
    labels: labels,
    datasets: [
      {
        label: "Debit Air",
        data: values,
        borderColor: "#2f6f52",
        backgroundColor: "rgba(47,111,82,0.15)",
        borderWidth: 3,
        fill: true,
        tension: 0.4,
        pointRadius: 4,
      },
    ],
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    legend: {
      display: false,
    },
    scales: {
      yAxes: [
        {
          ticks: {
            beginAtZero: false,
          },
        },
      ],
    },
  },
});
