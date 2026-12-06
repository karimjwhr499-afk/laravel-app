
  </div>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <script src="{{asset('dashboard')}}js/app.js"></script>
  <script>
    const blue = "#1a73e8";
    new Chart(document.getElementById("revenueChart"), {
      type: "line",
      data: {
        labels: ["Thu", "Fri", "Sat", "Sun", "Mon", "Tue", "Wed"],
        datasets: [{
          label: "Revenue",
          data: [28400, 31210, 35880, 27440, 40120, 38950, 48920],
          borderColor: blue,
          backgroundColor: "rgba(26,115,232,.12)",
          fill: true,
          tension: 0.4,
          pointRadius: 4,
          pointBackgroundColor: "#fff",
          pointBorderColor: blue,
          pointBorderWidth: 2
        }]
      },
      options: {
        plugins: { legend: { display: false } },
        scales: {
          y: { grid: { color: "#eef3fb" }, ticks: { callback: v => "$" + (v/1000) + "k" } },
          x: { grid: { display: false } }
        }
      }
    });
    new Chart(document.getElementById("statusChart"), {
      type: "doughnut",
      data: {
        labels: ["Delivered", "Shipped", "Processing", "Cancelled"],
        datasets: [{ data: [64, 21, 11, 4], backgroundColor: ["#0f9d58", "#4285f4", "#f4b400", "#db4437"], borderWidth: 0 }]
      },
      options: { cutout: "68%", plugins: { legend: { position: "bottom" } } }
    });
  </script>
</body>
</html>
