// Lấy dữ liệu từ thẻ canvas
const labels = JSON.parse(document.getElementById('revenueChart').getAttribute('data-labels'));
const data = JSON.parse(document.getElementById('revenueChart').getAttribute('data-data')).map(value => value / 1000000);

// Khởi tạo biểu đồ
const ctx = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Doanh thu (triệu VND)',
            data: data,
            borderColor: 'rgba(54, 162, 235, 1)',
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            borderWidth: 2,
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                ticks: {
                    callback: value => `${value.toFixed(1)} triệu`
                },
                title: {
                    display: true,
                    text: 'Đơn vị: triệu VND'
                }
            },
            x: {
                title: {
                    display: true,
                    text: 'Ngày'
                }
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: tooltipItem => `${tooltipItem.raw.toFixed(2)} triệu VND`
                }
            }
        }
    }
});
