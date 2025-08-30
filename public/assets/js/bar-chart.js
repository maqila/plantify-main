// Data for Bar Chart (Detection Counts by Category)
const categoryLabels = JSON.parse(document.getElementById('categoryLabels').value);
const categoryData = JSON.parse(document.getElementById('categoryData').value);

const barCtx = document.getElementById('detectionBarChart').getContext('2d');
new Chart(barCtx, {
    type: 'bar',
    data: {
        labels: categoryLabels,
        datasets: [{
            label: 'Detection Count',
            data: categoryData,
            backgroundColor: 'rgba(75, 192, 75, 0.6)', // Green color with transparency
            borderColor: 'rgba(34, 139, 34, 1)', // Dark green border
            borderWidth: 1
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
                    text: 'Count'
                }
            },
            x: {
                title: {
                    display: true,
                    text: 'Category'
                }
            }
        }
    }
});
