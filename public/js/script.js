  // Pie Chart
  new Chart(document.getElementById('pieChart'), {
    type: 'pie',
    data: {
      labels: ['Siap', 'Bimbingan', 'Belum'],
      datasets: [{
        data: [30, 15, 5]
      }]
    }
  });

  // Bar Chart
  new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
      labels: ['Kognitif', 'Motorik', 'Sosial', 'Membaca'],
      datasets: [{
        label: 'Nilai',
        data: [80, 75, 85, 70]
      }]
    }
  });