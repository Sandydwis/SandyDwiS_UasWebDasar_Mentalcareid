document.addEventListener("DOMContentLoaded", function () {

  
  const barCanvas = document.getElementById("barChart");
  if (barCanvas) {
    const barCtx = barCanvas.getContext("2d");

    const gangguan = ["Depresi", "Kecemasan", "Stres", "Bipolar", "Skizofrenia"];
    const jumlah = [12, 18, 10, 6, 4];

    const barWidth = 40;
    const gap = 35;
    const maxValue = Math.max(...jumlah);
    const chartHeight = 160;

    gangguan.forEach((label, i) => {
      const x = 50 + i * (barWidth + gap);
      const barHeight = (jumlah[i] / maxValue) * chartHeight;
      const y = 180 - barHeight;

      barCtx.fillStyle = "#4facfe";
      barCtx.fillRect(x, y, barWidth, barHeight);

      barCtx.fillStyle = "#333";
      barCtx.font = "12px Arial";
      barCtx.fillText(jumlah[i], x + 10, y - 5);
      barCtx.fillText(label, x - 10, 200);
    });
  }

 
  const pieCanvas = document.getElementById("pieChart");
  if (pieCanvas) {
    const pieCtx = pieCanvas.getContext("2d");

    const cfData = [65, 20, 15];
    const colors = ["#4facfe", "#00f2fe", "#cce5ff"];
    const labels = ["Tinggi", "Sedang", "Rendah"];

    let startAngle = 0;

    cfData.forEach((value, index) => {
      const sliceAngle = (value / 100) * Math.PI * 2;

      pieCtx.fillStyle = colors[index];
      pieCtx.beginPath();
      pieCtx.moveTo(110, 110);
      pieCtx.arc(110, 110, 90, startAngle, startAngle + sliceAngle);
      pieCtx.closePath();
      pieCtx.fill();

      startAngle += sliceAngle;
    });

    // legenda
    labels.forEach((text, i) => {
      pieCtx.fillStyle = colors[i];
      pieCtx.fillRect(230, 40 + i * 20, 12, 12);
      pieCtx.fillStyle = "#333";
      pieCtx.fillText(text + " (" + cfData[i] + "%)", 250, 50 + i * 20);
    });
  }

});
