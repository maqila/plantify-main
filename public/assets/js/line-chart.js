// Data for Line Chart (Detection Activity Over Time)
const monthlyLabels = JSON.parse(document.getElementById('monthlyLabels').value);
const monthlyData = JSON.parse(document.getElementById('monthlyData').value);

const lineCtx = document.getElementById('detectionLineChart').getContext('2d');
new Chart(lineCtx, {
    type: 'line',
    data: {
        labels: monthlyLabels,
        datasets: [{
            label: 'Monthly Detection Activity',
            data: monthlyData,
            fill: false,
            backgroundColor: 'rgba(54, 162, 235, 0.6)', // Blue color for points
            borderColor: 'rgba(54, 162, 235, 1)', // Blue color for line
            tension: 0.1
        }]
    },
    options: {
        responsive: true,  // Membuat chart responsif
        maintainAspectRatio: false,  // Memungkinkan ukuran chart disesuaikan dengan kontainer
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Detections'
                }
            },
            x: {
                title: {
                    display: true,
                    text: 'Month'
                }
            }
        }
    }
});
