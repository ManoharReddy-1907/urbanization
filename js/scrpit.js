// Mobile Navigation Toggle
const hamburger = document.querySelector('.hamburger');
const navLinks = document.querySelector('.nav-links');

if (hamburger) {
    hamburger.addEventListener('click', () => {
        navLinks.classList.toggle('active');
    });
}

// Close mobile menu when clicking on a link
document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', () => {
        navLinks.classList.remove('active');
    });
});

// Load Statistics from JSON
async function loadStatistics() {
    try {
        const response = await fetch('data/stats.json');
        const stats = await response.json();
        displayStatistics(stats);
        createPopulationChart(stats.populationData);
    } catch (error) {
        console.error('Error loading statistics:', error);
        displayFallbackStats();
    }
}

function displayStatistics(stats) {
    const statsGrid = document.getElementById('statsGrid');
    if (!statsGrid) return;

    const statsArray = [
        { number: stats.globalUrbanPopulation, label: 'Global Urban Population' },
        { number: stats.urbanizationRate, label: 'Global Urbanization Rate' },
        { number: stats.megacities, label: 'Megacities (10M+)' },
        { number: stats.slumPopulation, label: 'Slum Dwellers Worldwide' }
    ];

    statsGrid.innerHTML = statsArray.map(stat => `
        <div class="stat-card">
            <span class="stat-number">${stat.number}</span>
            <span class="stat-label">${stat.label}</span>
        </div>
    `).join('');
}

function displayFallbackStats() {
    const statsGrid = document.getElementById('statsGrid');
    if (!statsGrid) return;

    statsGrid.innerHTML = `
        <div class="stat-card">
            <span class="stat-number">4.4B+</span>
            <span class="stat-label">Global Urban Population</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">57%</span>
            <span class="stat-label">Global Urbanization Rate</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">34</span>
            <span class="stat-label">Megacities (10M+)</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">1B+</span>
            <span class="stat-label">Slum Dwellers Worldwide</span>
        </div>
    `;
}

function createPopulationChart(populationData) {
    const ctx = document.getElementById('populationChart');
    if (!ctx) return;

    // Fallback data if JSON not loaded
    const data = populationData || {
        years: ['1950', '1970', '1990', '2010', '2020', '2030', '2050'],
        percentages: [30, 37, 43, 52, 56, 60, 68]
    };

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: data.years,
            datasets: [{
                label: 'Urban Population (%)',
                data: data.percentages,
                borderColor: '#c6a43b',
                backgroundColor: 'rgba(198, 164, 59, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#2d6a2b',
                pointBorderColor: '#c6a43b',
                pointRadius: 5,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `${context.raw}% of global population`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    title: {
                        display: true,
                        text: 'Percentage of Urban Population'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Year'
                    }
                }
            }
        }
    });
}

// Contact Form Handling
const contactForm = document.getElementById('contactForm');
const formStatus = document.getElementById('formStatus');

if (contactForm) {
    contactForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const formData = {
            name: document.getElementById('name').value,
            email: document.getElementById('email').value,
            subject: document.getElementById('subject').value,
            message: document.getElementById('message').value
        };

        // Simulate form submission
        formStatus.textContent = 'Sending message...';
        formStatus.style.color = 'var(--gold-primary)';

        setTimeout(() => {
            formStatus.textContent = 'Thank you for your message! We will get back to you soon.';
            formStatus.style.color = 'var(--green-primary)';
            contactForm.reset();
            
            setTimeout(() => {
                formStatus.textContent = '';
            }, 5000);
        }, 1500);
    });
}

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Add scroll animation for elements
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

document.querySelectorAll('.feature-card, .problem-card, .case-study, .solution-card').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)';
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(el);
});

// Initialize statistics page if on statistics.html
if (window.location.pathname.includes('statistics.html')) {
    loadStatistics();
}