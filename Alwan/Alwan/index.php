<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Monitoring ESP8266 - ALWAN</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
:root{
  --bg:#020617;
  --card:#0f172a;
  --accent:#38bdf8;
  --soft:#94a3b8;
}

*{
  box-sizing:border-box;
}

body{
  margin:0;
  height:100vh;
  background:var(--bg);
  color:white;
  font-family:Segoe UI, sans-serif;
  display:flex;
  align-items:center;
  justify-content:center;
}

.container{
  width:95%;
  max-width:1200px;
  display:grid;
  grid-template-columns:1fr 2fr;
  gap:20px;
}

/* ===== LEFT PANEL ===== */
.info{
  background:var(--card);
  padding:24px;
  border-radius:16px;
  display:flex;
  flex-direction:column;
  justify-content:space-between;
}

.info h2{
  margin:0 0 10px;
}

.meta{
  font-size:14px;
  color:var(--soft);
  margin-bottom:20px;
}

.value-box{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:16px;
}

.box{
  background:#020617;
  border-radius:12px;
  padding:16px;
  text-align:center;
}

.box span{
  display:block;
  font-size:14px;
  color:var(--soft);
}

.box b{
  font-size:28px;
  color:var(--accent);
}

.status{
  margin-top:20px;
  padding:12px;
  border-radius:12px;
  background:#020617;
  text-align:center;
  font-size:16px;
}

/* ===== RIGHT PANEL ===== */
.chart-card{
  background:var(--card);
  padding:20px;
  border-radius:16px;
  display:flex;
  align-items:center;
}

/* ===== RESPONSIVE ===== */
@media(max-width:900px){
  .container{
    grid-template-columns:1fr;
  }
}
</style>
</head>

<body>

<div class="container">

  <!-- LEFT -->
  <div class="info">
    <div>
      <h2>Monitoring Suhu & Kelembapan</h2>
      <div class="meta">
        Nama: <b>ALWAN</b><br>
        NIM: <b>G.231.23.0034</b>
      </div>

      <div class="value-box">
        <div class="box">
          <span>Suhu</span>
          <b id="s">--</b>
        </div>
        <div class="box">
          <span>Kelembapan</span>
          <b id="h">--</b>
        </div>
        <div class="box">
          <span>Waktu</span>
          <b id="t">--</b>
        </div>
        <div class="box">
          <span>Status</span>
          <b id="status">--</b>
        </div>
      </div>
    </div>
  </div>

  <!-- RIGHT -->
  <div class="chart-card">
    <canvas id="chart"></canvas>
  </div>

</div>

<script>
const ctx = document.getElementById("chart").getContext("2d");

const chart = new Chart(ctx,{
  type:'line',
  data:{
    labels:[],
    datasets:[
      {
        label:'Suhu (°C)',
        data:[],
        tension:0.4,
        borderWidth:2
      },
      {
        label:'Kelembapan (%)',
        data:[],
        tension:0.4,
        borderWidth:2
      }
    ]
  },
  options:{
    animation:false,
    responsive:true
  }
});

setInterval(()=>{
  fetch("sensor_latest.php")
  .then(r=>r.json())
  .then(d=>{
    document.getElementById("s").innerText = d.suhu + " °C";
    document.getElementById("h").innerText = d.kelembapan + " %";
    document.getElementById("t").innerText = d.waktu.split(" ")[1];

    let status="Aman";
    if(d.kelembapan>=60 && d.kelembapan<70)
      status="Uap Air ↑";
    else if(d.kelembapan>=70)
      status="Uap Air Tinggi";

    document.getElementById("status").innerText = status;

    chart.data.labels.push(d.waktu.split(" ")[1]);
    chart.data.datasets[0].data.push(d.suhu);
    chart.data.datasets[1].data.push(d.kelembapan);

    if(chart.data.labels.length>20){
      chart.data.labels.shift();
      chart.data.datasets.forEach(ds=>ds.data.shift());
    }

    chart.update();
  });
},2000);
</script>

</body>
</html>
