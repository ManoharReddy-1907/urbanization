<?php
require_once 'db.php';
logPageView('statistics');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Urbanization Statistics | Data & Insights</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <h1>Urban<span>Watch</span></h1>
            </div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="problems.php">Problems</a></li>
                <li><a href="statistics.php" class="active">Statistics</a></li>
                <li><a href="cases.php">Case Studies</a></li>
                <li><a href="solutions.php">Solutions</a></li>
                <li><a href="contact.php">Contact</a></li>
                <?php if (isLoggedIn()): ?>
                    <li><a href="user-dashboard.php">Dashboard</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="signup.php">Sign Up</a></li>
                <?php endif; ?>
            </ul>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <section class="page-header">
        <div class="container">
            <h1>Urbanization Statistics</h1>
            <p>Comprehensive data and visualizations on global urban trends</p>
            <div class="header-stats">
                <div class="mini-stat">
                    <span class="mini-stat-number">4.4 Billion</span>
                    <span class="mini-stat-label">Urban Population</span>
                </div>
                <div class="mini-stat">
                    <span class="mini-stat-number">57%</span>
                    <span class="mini-stat-label">Global Rate</span>
                </div>
                <div class="mini-stat">
                    <span class="mini-stat-number">34</span>
                    <span class="mini-stat-label">Megacities</span>
                </div>
            </div>
        </div>
    </section>

    <section class="stats-dashboard">
        <div class="container">
            <!-- Key Metrics Cards -->
            <div class="metrics-grid" id="metricsGrid">
                <!-- Dynamic content loaded via JS -->
            </div>

            <!-- Chart Controls -->
            <div class="chart-controls">
                <button class="chart-btn active" data-chart="population">Population Growth</button>
                <button class="chart-btn" data-chart="regional">Regional Distribution</button>
                <button class="chart-btn" data-chart="projection">Future Projections</button>
                <button class="chart-btn" data-chart="slum">Slum Population</button>
            </div>

            <!-- Main Chart Container -->
            <div class="chart-container">
                <canvas id="mainChart" width="800" height="400"></canvas>
            </div>

            <!-- Regional Data Table -->
            <div class="data-table-container">
                <h3>Regional Urbanization Data (2024)</h3>
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Region</th>
                                <th>Urban Population</th>
                                <th>Urbanization Rate</th>
                                <th>Annual Growth</th>
                                <th>Megacities</th>
                            </tr>
                        </thead>
                        <tbody id="regionalTableBody">
                            <!-- Dynamic content -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Top Megacities -->
            <div class="megacities-section">
                <h3>World's Largest Megacities (2024)</h3>
                <div class="megacities-grid" id="megacitiesGrid">
                    <!-- Dynamic content -->
                </div>
            </div>

            <!-- Interesting Facts -->
            <div class="facts-section">
                <h3>Did You Know?</h3>
                <div class="facts-grid" id="factsGrid">
                    <div class="fact-card">
                        <div class="fact-icon">🏙️</div>
                        <p>Tokyo is the world's largest metropolitan area with <strong>37.4 million</strong> people</p>
                    </div>
                    <div class="fact-card">
                        <div class="fact-icon">📈</div>
                        <p>Africa's urban population is expected to triple by 2050</p>
                    </div>
                    <div class="fact-card">
                        <div class="fact-icon">🏠</div>
                        <p>Over <strong>1 billion</strong> people live in slum conditions globally</p>
                    </div>
                    <div class="fact-card">
                        <div class="fact-icon">🌍</div>
                        <p>By 2050, <strong>68%</strong> of the world will live in urban areas</p>
                    </div>
                </div>
            </div>

            <!-- Download Section -->
            <div class="download-section">
                <h3>Download Data</h3>
                <p>Get the complete dataset in CSV format for your research</p>
                <button class="btn btn-primary" id="downloadDataBtn">Download CSV</button>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 Urbanization Watch. All rights reserved. Data sources: UN World Urbanization Prospects, World Bank</p>
        </div>
    </footer>

    <script>
        // Comprehensive dataset
        const urbanizationData = {
            metrics: [
                { value: "4.4B", label: "Global Urban Population", change: "+2.3%", trend: "up" },
                { value: "57%", label: "Urbanization Rate", change: "+1.8%", trend: "up" },
                { value: "34", label: "Megacities (10M+)", change: "+12", trend: "up" },
                { value: "1.1B", label: "Slum Dwellers", change: "+15%", trend: "up" },
                { value: "83%", label: "North America Urban", change: "+0.5%", trend: "up" },
                { value: "$42T", label: "Urban GDP", change: "+5.6%", trend: "up" }
            ],
            populationData: {
                years: ['1950', '1960', '1970', '1980', '1990', '2000', '2010', '2020', '2024', '2030', '2040', '2050'],
                percentages: [29.6, 33.9, 36.6, 39.3, 43.0, 46.7, 51.6, 56.2, 57.5, 60.4, 64.5, 68.4]
            },
            regionalData: [
                { region: "North America", population: "312M", rate: "83%", growth: "0.9%", megacities: "4" },
                { region: "Latin America", population: "541M", rate: "81%", growth: "1.3%", megacities: "6" },
                { region: "Europe", population: "560M", rate: "75%", growth: "0.4%", megacities: "3" },
                { region: "Oceania", population: "27M", rate: "68%", growth: "1.1%", megacities: "1" },
                { region: "Asia", population: "2.3B", rate: "52%", growth: "2.2%", megacities: "18" },
                { region: "Africa", population: "619M", rate: "43%", growth: "3.5%", megacities: "2" }
            ],
            futureProjections: {
                years: ['2024', '2030', '2040', '2050', '2060', '2070', '2080', '2090', '2100'],
                asia: [52, 55, 60, 66, 71, 75, 78, 81, 83],
                africa: [43, 48, 56, 64, 71, 77, 82, 86, 89],
                europe: [75, 76, 78, 80, 82, 83, 84, 85, 86],
                america: [82, 83, 85, 86, 88, 89, 90, 91, 92]
            },
            slumData: {
                regions: ['Sub-Saharan Africa', 'Central/Southern Asia', 'Eastern/Southeastern Asia', 'Latin America', 'Northern Africa/Western Asia', 'Developed Regions'],
                percentages: [53.6, 28.9, 18.4, 17.1, 13.2, 6.8]
            },
            megacities: [
                { rank: 1, name: "Tokyo", country: "Japan", population: "37.4M", density: "6,158/km²" },
                { rank: 2, name: "Delhi", country: "India", population: "32.9M", density: "12,105/km²" },
                { rank: 3, name: "Shanghai", country: "China", population: "29.2M", density: "8,250/km²" },
                { rank: 4, name: "Dhaka", country: "Bangladesh", population: "23.9M", density: "23,234/km²" },
                { rank: 5, name: "São Paulo", country: "Brazil", population: "22.6M", density: "7,400/km²" },
                { rank: 6, name: "Mexico City", country: "Mexico", population: "22.3M", density: "6,000/km²" },
                { rank: 7, name: "Cairo", country: "Egypt", population: "22.0M", density: "10,000/km²" },
                { rank: 8, name: "Beijing", country: "China", population: "21.4M", density: "5,800/km²" },
                { rank: 9, name: "Mumbai", country: "India", population: "21.3M", density: "20,482/km²" },
                { rank: 10, name: "Osaka", country: "Japan", population: "19.1M", density: "4,600/km²" }
            ]
        };

        let currentChart = null;

        // Initialize the page
        function init() {
            displayMetrics();
            displayRegionalTable();
            displayMegacities();
            createChart('population');
            setupChartControls();
            setupDownloadButton();
        }

        // Display metrics cards
        function displayMetrics() {
            const metricsGrid = document.getElementById('metricsGrid');
            metricsGrid.innerHTML = urbanizationData.metrics.map(metric => `
                <div class="metric-card">
                    <div class="metric-value">${metric.value}</div>
                    <div class="metric-label">${metric.label}</div>
                    <div class="metric-change ${metric.trend}">${metric.change}</div>
                </div>
            `).join('');
        }

        // Display regional table
        function displayRegionalTable() {
            const tableBody = document.getElementById('regionalTableBody');
            tableBody.innerHTML = urbanizationData.regionalData.map(region => `
                <tr>
                    <td><strong>${region.region}</strong></td>
                    <td>${region.population}</td>
                    <td>${region.rate}</td>
                    <td class="growth-positive">${region.growth}</td>
                    <td>${region.megacities}</td>
                </tr>
            `).join('');
        }

        // Display megacities grid
        function displayMegacities() {
            const megacitiesGrid = document.getElementById('megacitiesGrid');
            megacitiesGrid.innerHTML = urbanizationData.megacities.map(city => `
                <div class="megacity-card">
                    <div class="megacity-rank">#${city.rank}</div>
                    <div class="megacity-name">${city.name}</div>
                    <div class="megacity-country">${city.country}</div>
                    <div class="megacity-population">${city.population}</div>
                    <div class="megacity-density">${city.density}</div>
                </div>
            `).join('');
        }

        // Create charts
        function createChart(type) {
            const ctx = document.getElementById('mainChart').getContext('2d');
            
            if (currentChart) {
                currentChart.destroy();
            }

            let chartConfig = {};

            switch(type) {
                case 'population':
                    chartConfig = {
                        type: 'line',
                        data: {
                            labels: urbanizationData.populationData.years,
                            datasets: [{
                                label: 'Urban Population (%)',
                                data: urbanizationData.populationData.percentages,
                                borderColor: '#c6a43b',
                                backgroundColor: 'rgba(198, 164, 59, 0.1)',
                                borderWidth: 3,
                                fill: true,
                                tension: 0.4,
                                pointBackgroundColor: '#2d6a2b',
                                pointBorderColor: '#c6a43b',
                                pointRadius: 4,
                                pointHoverRadius: 6
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            plugins: {
                                legend: { position: 'top' },
                                tooltip: {
                                    callbacks: {
                                        label: (context) => `${context.raw}% of global population`
                                    }
                                }
                            },
                            scales: {
                                y: { beginAtZero: true, max: 100, title: { display: true, text: 'Percentage (%)' } },
                                x: { title: { display: true, text: 'Year' } }
                            }
                        }
                    };
                    break;

                case 'regional':
                    chartConfig = {
                        type: 'bar',
                        data: {
                            labels: urbanizationData.regionalData.map(r => r.region),
                            datasets: [{
                                label: 'Urbanization Rate (%)',
                                data: urbanizationData.regionalData.map(r => parseInt(r.rate)),
                                backgroundColor: 'rgba(45, 106, 43, 0.8)',
                                borderColor: '#2d6a2b',
                                borderWidth: 2,
                                borderRadius: 8
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            plugins: {
                                legend: { position: 'top' },
                                tooltip: { callbacks: { label: (context) => `${context.raw}% urbanized` } }
                            },
                            scales: { y: { beginAtZero: true, max: 100, title: { display: true, text: 'Urbanization Rate (%)' } } }
                        }
                    };
                    break;

                case 'projection':
                    chartConfig = {
                        type: 'line',
                        data: {
                            labels: urbanizationData.futureProjections.years,
                            datasets: [
                                { label: 'Asia', data: urbanizationData.futureProjections.asia, borderColor: '#c6a43b', borderWidth: 2, fill: false },
                                { label: 'Africa', data: urbanizationData.futureProjections.africa, borderColor: '#e0c77a', borderWidth: 2, fill: false },
                                { label: 'Europe', data: urbanizationData.futureProjections.europe, borderColor: '#2d6a2b', borderWidth: 2, fill: false },
                                { label: 'Americas', data: urbanizationData.futureProjections.america, borderColor: '#4a8c48', borderWidth: 2, fill: false }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            plugins: { legend: { position: 'top' } },
                            scales: { y: { beginAtZero: true, max: 100, title: { display: true, text: 'Urbanization Rate (%)' } } }
                        }
                    };
                    break;

                case 'slum':
                    chartConfig = {
                        type: 'pie',
                        data: {
                            labels: urbanizationData.slumData.regions,
                            datasets: [{
                                data: urbanizationData.slumData.percentages,
                                backgroundColor: ['#c6a43b', '#e0c77a', '#2d6a2b', '#4a8c48', '#9e7e2c', '#1e4a1c'],
                                borderWidth: 0
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            plugins: {
                                legend: { position: 'right' },
                                tooltip: { callbacks: { label: (context) => `${context.label}: ${context.raw}%` } }
                            }
                        }
                    };
                    break;
            }

            currentChart = new Chart(ctx, chartConfig);
        }

        // Setup chart control buttons
        function setupChartControls() {
            const buttons = document.querySelectorAll('.chart-btn');
            buttons.forEach(btn => {
                btn.addEventListener('click', () => {
                    buttons.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    const chartType = btn.getAttribute('data-chart');
                    createChart(chartType);
                });
            });
        }

        // Download CSV data
        function setupDownloadButton() {
            const downloadBtn = document.getElementById('downloadDataBtn');
            if (downloadBtn) {
                downloadBtn.addEventListener('click', () => {
                    let csvContent = "Year,Urban Population Percentage\n";
                    urbanizationData.populationData.years.forEach((year, index) => {
                        csvContent += `${year},${urbanizationData.populationData.percentages[index]}\n`;
                    });
                    
                    csvContent += "\n\nRegional Data\nRegion,Urban Population,Rate,Annual Growth\n";
                    urbanizationData.regionalData.forEach(region => {
                        csvContent += `${region.region},${region.population},${region.rate},${region.growth}\n`;
                    });
                    
                    const blob = new Blob([csvContent], { type: 'text/csv' });
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = 'urbanization_data.csv';
                    a.click();
                    URL.revokeObjectURL(url);
                });
            }
        }

        // Add scroll animation for cards
        const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.metric-card, .megacity-card, .fact-card').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', init);
    </script>
</body>
</html>