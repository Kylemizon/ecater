const userCount = document.getElementById('userCount');

async function fetchUserCount() {
    try {
        const res = await fetch("user.php"); 
        const data = await res.json(); // parse JSON

        if (data.success) {
            userCount.textContent = data.total_users; // show number
            console.log('Total Users:', data.total_users);
        } else {
            console.error('Server Error:', data.message);
        }
    } catch (err) {
        console.error('Fetch Error:', err);
    }
}

// Run after DOM is ready
document.addEventListener('DOMContentLoaded', fetchUserCount);

const employeeCount = document.getElementById('employeeCount');
const bookingCount = document.getElementById('bookingCount');
const incomeCount = document.getElementById('incomeCount');

async function fetchDashboardCounts() {
    try {
        const res = await fetch("dashboard_counts.php"); // PHP endpoint
        const data = await res.json();

        if (data.success) {
            employeeCount.textContent = data.total_employees;
            bookingCount.textContent = data.total_bookings;
            incomeCount.textContent = parseFloat(data.monthly_income).toFixed(2);

            console.log('Dashboard Counts:', data);
        } else {
            console.error('Server Error:', data.message);
        }
    } catch (err) {
        console.error('Fetch Error:', err);
    }
}

document.addEventListener('DOMContentLoaded', fetchDashboardCounts);


