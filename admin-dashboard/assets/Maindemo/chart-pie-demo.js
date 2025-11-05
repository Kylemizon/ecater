{/* <script>
document.addEventListener("DOMContentLoaded", () => {
    fetch('package_court.php')
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                console.error("Error loading data:", data.message);
                return;
            }

            // Generate random colors for each dataset
            const colors = data.labels.map(() => 
                `hsl(${Math.floor(Math.random() * 360)}, 70%, 55%)`
            );

            const ctx = document.getElementById("myPieChart");

            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: data.labels,
                    datasets: [{
                        data: data.counts,
                        backgroundColor: colors,
                        borderColor: '#fff',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#292b2c',
                                font: { size: 14 }
                            }
                        },
                        title: {
                            display: true,
                            text: 'Most Frequently Booked Packages',
                            font: { size: 18 }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.parsed;
                                    return `${label}: ${value} bookings`;
                                }
                            }
                        }
                    }
                }
            });

            // Log the most used package
            console.log("Most used package:", data.most_used);
        })
        .catch(error => console.error("Fetch error:", error));
});
</script> */}
