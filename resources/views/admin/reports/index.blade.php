@extends('layouts.admin')
@section('title', 'Báo cáo')

@section('content')
<div class="container my-5">
    <h1 class="mb-4">Báo cáo doanh thu</h1>
    <p class="lead mb-4">Dưới đây là các báo cáo tổng quan về doanh thu từ các danh mục, theo ngày, theo tháng, năm và phương thức thanh toán.</p>

    <!-- Tổng số đơn hàng và khách hàng -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Tổng số đơn hàng</h5>
                    <p class="card-text">{{ $totalOrders }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Tổng số khách hàng</h5>
                    <p class="card-text">{{ $totalCustomers }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Các nút để chọn biểu đồ -->
    <div class="btn-group mt-4 mb-4" role="group">
        <button type="button" class="btn btn-primary" onclick="showChart('categoryRevenueChart')">Doanh thu theo danh mục</button>
        <button type="button" class="btn btn-primary" onclick="showChart('revenueByDateChart')">Doanh thu theo ngày</button>
        <button type="button" class="btn btn-primary" onclick="showChart('revenueByMonthChart')">Doanh thu theo tháng</button>
        <button type="button" class="btn btn-primary" onclick="showChart('revenueByYearChart')">Doanh thu theo năm</button>
        <button type="button" class="btn btn-primary" onclick="showChart('revenueByPaymentMethodChart')">Doanh thu theo phương thức thanh toán</button>
    </div>

    <!-- Biểu đồ và thông số -->
    <div class="row">
        <!-- Biểu đồ -->
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <canvas id="categoryRevenueChart" style="display: none;"></canvas>
                    <canvas id="revenueByDateChart" style="display: none;"></canvas>
                    <canvas id="revenueByMonthChart" style="display: none;"></canvas>
                    <canvas id="revenueByYearChart" style="display: none;"></canvas>
                    <canvas id="revenueByPaymentMethodChart" style="display: none;"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Thông số -->
        <div class="col-md-4">
            <div id="chartStats" class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Thông số báo cáo</h5>
                    <ul id="statsList" class="list-group">
                        <!-- Các thông số sẽ được thêm động vào đây -->
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Ẩn tất cả các biểu đồ ngoại trừ biểu đồ đầu tiên
    showChart('categoryRevenueChart');

    const backgroundColors = [
        'rgba(75, 192, 192, 0.5)', 
        'rgba(54, 162, 235, 0.5)', 
        'rgba(255, 206, 86, 0.5)', 
        'rgba(153, 102, 255, 0.5)', 
        'rgba(255, 159, 64, 0.5)'
    ];
    const borderColors = [
        'rgba(75, 192, 192, 1)', 
        'rgba(54, 162, 235, 1)', 
        'rgba(255, 206, 86, 1)', 
        'rgba(153, 102, 255, 1)', 
        'rgba(255, 159, 64, 1)'
    ];

    // Hàm để hiển thị biểu đồ khi nhấn nút
    function showChart(chartId) {
        const charts = document.querySelectorAll('canvas');
        charts.forEach(chart => chart.style.display = 'none');
        document.getElementById(chartId).style.display = 'block';

        // Cập nhật thông số tương ứng
        updateChartStats(chartId);
    }

    // Hàm cập nhật thông số bên cạnh biểu đồ
    function updateChartStats(chartId) {
        const statsList = document.getElementById('statsList');
        statsList.innerHTML = ''; // Làm mới danh sách thống kê

        let statsData = [];
        
        if (chartId === 'categoryRevenueChart') {
            statsData = @json($categoryRevenue);
        } else if (chartId === 'revenueByDateChart') {
            statsData = @json($revenueByDate);
        } else if (chartId === 'revenueByMonthChart') {
            statsData = @json($revenueByMonth);
        } else if (chartId === 'revenueByYearChart') {
            statsData = @json($revenueByYear);
        } else if (chartId === 'revenueByPaymentMethodChart') {
            statsData = @json($revenueByPaymentMethod);
        }

        statsData.forEach(item => {
            const li = document.createElement('li');
            li.classList.add('list-group-item');
            li.innerHTML = `${item.label || 'Tổng tiền'}: ${item.total_revenue || 0}`;
            statsList.appendChild(li);
        });
    }

    // Biểu đồ doanh thu theo từng danh mục
    var ctx1 = document.getElementById('categoryRevenueChart').getContext('2d');
    var categoryRevenueChart = new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: @json($categoryRevenue->pluck('category_id')),
            datasets: [{
                label: 'Doanh thu',
                data: @json($categoryRevenue->pluck('total_revenue')),
                backgroundColor: backgroundColors,
                borderColor: borderColors,
                borderWidth: 2,
                barThickness: 30
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Biểu đồ doanh thu theo ngày
    var ctx2 = document.getElementById('revenueByDateChart').getContext('2d');
    var revenueByDateChart = new Chart(ctx2, {
        type: 'line',
        data: {
            labels: @json($revenueByDate->pluck('date')),
            datasets: [{
                label: 'Doanh thu theo ngày',
                data: @json($revenueByDate->pluck('total_revenue')),
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 2,
                tension: 0.3,
                fill: true
            }]
        }
    });

    // Biểu đồ doanh thu theo tháng
    var ctx3 = document.getElementById('revenueByMonthChart').getContext('2d');
    var revenueByMonthChart = new Chart(ctx3, {
        type: 'bar',
        data: {
            labels: @json($revenueByMonth->pluck('month')),
            datasets: [{
                label: 'Doanh thu theo tháng',
                data: @json($revenueByMonth->pluck('total_revenue')),
                backgroundColor: 'rgba(153, 102, 255, 0.5)',
                borderColor: 'rgba(153, 102, 255, 1)',
                borderWidth: 2,
                barThickness: 30
            }]
        }
    });

    // Biểu đồ doanh thu theo năm
    var ctx4 = document.getElementById('revenueByYearChart').getContext('2d');
    var revenueByYearChart = new Chart(ctx4, {
        type: 'bar',
        data: {
            labels: @json($revenueByYear->pluck('year')),
            datasets: [{
                label: 'Doanh thu theo năm',
                data: @json($revenueByYear->pluck('total_revenue')),
                backgroundColor: 'rgba(255, 159, 64, 0.5)',
                borderColor: 'rgba(255, 159, 64, 1)',
                borderWidth: 2,
                barThickness: 30
            }]
        }
    });

    // Biểu đồ doanh thu theo phương thức thanh toán
    var ctx5 = document.getElementById('revenueByPaymentMethodChart').getContext('2d');
    var revenueByPaymentMethodChart = new Chart(ctx5, {
        type: 'pie',
        data: {
            labels: @json($revenueByPaymentMethod->pluck('payment_method')),
            datasets: [{
                data: @json($revenueByPaymentMethod->pluck('total_revenue')),
                backgroundColor: backgroundColors,
                borderColor: borderColors,
                borderWidth: 2
            }]
        }
    });

    // Gắn hàm showChart vào window để gọi từ HTML
    window.showChart = showChart;
});
</script>
@endsection
