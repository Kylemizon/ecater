

<?php 

session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: logout.php');
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<?php include 'include/head.php'; ?>
<body class="sb-nav-fixed">
    <?php include 'include/nav.php'; ?>
    <div id="layoutSidenav">
        <?php include 'include/sidebar.php'; ?>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Dashboard</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>

                    <!-- Dashboard Cards -->
                    <div class="row">
                        <div class="col-xl-3 col-md-6">
                            <div class="card bg-primary text-white mb-4">
                                <div class="card-body">Total Users: <span id="userCount">0</span></div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card bg-primary text-white mb-4">
                                <div class="card-body">Employees: <span id="employeeCount">0</span></div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card bg-warning text-white mb-4">
                                <div class="card-body">Bookings: <span id="bookingCount">0</span></div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card bg-success text-white mb-4">
                                <div class="card-body">Monthly Income: $<span id="incomeCount">0.00</span></div>
                            </div>
                        </div>
                    </div>

                    <!-- Area Chart: Daily Bookings -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-chart-area me-1"></i>
                            Daily Bookings This Month
                        </div>
                        <div class="card-body">
                            <canvas id="myAreaChart1" width="100%" height="40"></canvas>
                        </div>
                    </div>

                    <!-- Bar Chart: Monthly Income -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-chart-bar me-1"></i>
                            Monthly Income
                        </div>
                        <div class="card-body">
                            <canvas id="myBarChart" width="100%" height="40"></canvas>
                        </div>
                    </div>

                </div>
            </main>
            <?php include 'include/footer.php'; ?>
        </div>
    </div>

    <!-- JS Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>

  <script>
let barChartInstance = null;
let areaChartInstance = null;
let pieChartInstance = null;

async function loadDashboardData() {
    try {
        // Fetch main dashboard counts & monthly income
        const resDashboard = await fetch('dashboard_counts.php');
        const dashboardData = await resDashboard.json();

        if (!dashboardData.success) throw new Error(dashboardData.message || 'Failed to load dashboard data');

        // Update cards
        document.getElementById('userCount').textContent = dashboardData.total_users;
        document.getElementById('employeeCount').textContent = dashboardData.total_employees;
        document.getElementById('bookingCount').textContent = dashboardData.total_bookings;
        document.getElementById('incomeCount').textContent = dashboardData.monthly_income.toFixed(2);

        // Monthly Income Bar Chart
        const barCtx = document.getElementById("myBarChart");
        if (barChartInstance) barChartInstance.destroy();
        barChartInstance = new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],
                datasets: [{
                    label: "Revenue",
                    backgroundColor: "rgba(2,117,216,1)",
                    borderColor: "rgba(2,117,216,1)",
                    data: dashboardData.income_per_month,
                }]
            },
            options: {
                responsive: true,
                scales: {
                    x: { grid: { display: false } },
                    y: { beginAtZero: true, ticks: { stepSize: 5000 } }
                },
                plugins: { legend: { display: false } }
            }
        });

        // Fetch Daily Bookings data
        const resDaily = await fetch('daily_booking.php');
        const dailyData = await resDaily.json();
        if (!dailyData.success) throw new Error(dailyData.message || 'Failed to load daily bookings');

        // Daily Bookings Area Chart
        const areaCtx = document.getElementById("myAreaChart1");
        if (areaChartInstance) areaChartInstance.destroy();
        areaChartInstance = new Chart(areaCtx, {
            type: 'line',
            data: {
                labels: Array.from({length: dailyData.days_in_month}, (_, i) => i + 1),
                datasets: [
                    {
                        label: 'Created Bookings',
                        tension: 0.3,
                        backgroundColor: "rgba(0,123,255,0.2)",
                        borderColor: "rgba(2,117,216,1)",
                        data: Object.values(dailyData.created_bookings),
                        fill: true
                    },
                    {
                        label: 'Events Scheduled',
                        tension: 0.3,
                        backgroundColor: "rgba(40,167,69,0.2)",
                        borderColor: "rgba(40,167,69,1)",
                        data: Object.values(dailyData.event_bookings),
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom' } },
                scales: {
                    x: { grid: { display: false } },
                    y: { beginAtZero: true, ticks: { stepSize: 1, max: Math.max(...Object.values(dailyData.created_bookings), ...Object.values(dailyData.event_bookings)) + 5 } }
                }
            }
        });

        // Fetch Package Pie Chart data
        const resPie = await fetch('package_court.php');
        const pieData = await resPie.json();
        if (!pieData.success) throw new Error(pieData.message || 'Failed to load package data');

    } catch (err) {
        console.error('Error loading dashboard:', err);
    }
}

document.addEventListener('DOMContentLoaded', loadDashboardData);
</script>

</body>
</html>
