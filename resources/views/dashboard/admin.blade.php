<!DOCTYPE html>
<html lang="fr">

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - E-commerce</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            display: flex;
            min-height: 100vh;
            background-color: #f8f9fc;
            color: #343a40;
        }

        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #1d3557 0%, #314a6c 100%);
            color: #fff;
            padding: 2rem 1rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
        }

        .sidebar h2 {
            font-size: 1.8rem;
            margin-bottom: 2rem;
            text-align: center;
        }

        .sidebar a {
            text-decoration: none;
            color: #f1faee;
            margin: 1rem 0;
            display: block;
            font-size: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .main {
            flex: 1;
            padding: 2rem 3rem;
        }

        .main-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .main-header input {
            padding: 0.6rem 1rem;
            border: 1px solid #ccc;
            border-radius: 25px;
            outline: none;
            width: 250px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.07);
            transition: 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .card h3 {
            font-size: 1rem;
            margin-bottom: 0.3rem;
            color: #6c757d;
        }

        .card p {
            font-size: 1.6rem;
            font-weight: 700;
            color: #1d3557;
        }

        canvas {
            margin-top: 3rem;
            background: #fff;
            padding: 1rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .content-section {
            display: none;
            /* Hide all sections by default */
        }

        .active-section {
            display: block;
            /* Show the active section */
        }

        .dashboard-main {
            display: stretch;
            flex-direction: row;
            gap: 2rem;
            align-items: stretch;
            /*graphique and top 5 vendor in same row*/
            margin-top: 3rem;
        }

        .top-sellers-card {
            flex: 1;
            max-width: 30%;
            height: 300px;
            overflow-y: auto;
            padding: 1rem 1.5rem;
        }

        .circular-wrapper {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .circular-card {
            width: 100%;
            box-shadow: none;
            padding: 0.5rem 0;
        }

        .circular-progress {
            position: relative;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: conic-gradient(#bb92a7 calc(var(--percentage) * 1%), #e0e0e0 0%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            font-size: 0.8rem;
        }

        .circular-progress span {
            position: absolute;
            font-weight: bold;
            font-size: 0.8rem;
        }
    </style>

    @stack('styles')
</head>

<body>
    <aside class="sidebar">
        <div>
            <h2>🛍 Admin</h2>
            <a href="#dashboard">🏠 Dashboard</a>
            <a href="#utilisateurs">👤 Users</a>
            <a href="#produits">📦 Products</a>
            <a href="#commandes">🧾 Orders</a>
            <a href="#commandes perso">📝 CustomOrders</a>
            <a href="#categories">🛍️ Categories</a>
            <a href="#avatar">👩‍💼 Avatars</a>
        </div>

    </aside>

    <main class="main">
        <div class="main-header">
            <h1>📊 Admin Dashboard</h1>
            <input type="search" placeholder="🔍 research...">
        </div>

        <!-- Sections -->
        <div id="dashboard" class="content-section active-section">
            <div class="cards">
                <div class="card">
                    <h3>Users</h3>
                    <p>{{ $userCount }}</p>
                </div>
                <div class="card">
                    <h3>Orders</h3>
                    <p>{{ $orderCount }}</p>
                </div>
                <div class="card">
                    <h3>Products</h3>
                    <p>{{ $productCount }}</p>
                </div>
                <div class="card">
                    <h3>Total sales</h3>
                    @php
                        $totalSales = 0;
                        foreach ($orders as $order) {
                            $totalSales += $order->total_price;
                        }
                    @endphp
                    <p>${{ $totalSales }}</p>
                </div>
            </div>
            <div class="dashboard-main" style="display: flex; gap: 2rem; align-items: flex-start; margin-top: 3rem;">
                <canvas id="earningChart" height="200px" style="flex: 2; max-width: 70%;"></canvas>

                <div class="card top-sellers-card mt-0 p-4"
                    style="flex: 1; max-width: 30%; height: 350px; overflow-y: auto;">
                    <h3 class="text-muted mb-4">🏆 Top 5 Vendeurs</h3>
                    <div class="circular-wrapper" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        @php
                            $maxRevenue = max($topSellers->pluck('total_revenue')->toArray());
                        @endphp
                        @foreach ($topSellers as $seller)
                            @php
                                $percentage = $maxRevenue ? ($seller->total_revenue / $maxRevenue) * 100 : 0;
                            @endphp
                            <div class="circular-card" style="width: 100%; box-shadow:none; padding: 0.5rem 0;">
                                <div class="circular-progress"
                                    style="--percentage: {{ number_format($percentage, 0) }}; margin-bottom: 0.5rem;">
                                    <span>{{ number_format($percentage, 0) }}%</span>
                                </div>
                                <div><strong>{{ $seller->name ?? 'N/A' }}</strong></div>
                                <small>${{ number_format($seller->total_revenue, 2) }}</small>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div id="utilisateurs" class="content-section">
            @include('dashboard.users', ['users' => $users])
        </div>

        <div id="produits" class="content-section">
            @include('dashboard.products', ['products' => $products])
        </div>

        <div id="commandes" class="content-section">
            @include('dashboard.orders', ['orders' => $orders])
        </div>
        <div id="commandes perso" class="content-section">
            @include('dashboard.custom_orders', ['customOrders' => $customOrder])

        </div>

        <div id="categories" class="content-section">
            @include('dashboard.category', ['categories' => $categories])
        </div>


        <div id="avatar" class="content-section">
            @include('dashboard.avatar', ['avatars' => $avatars])
        </div>

    </main>

    <script>
        // Graphique Chart.js
        const ctx = document.getElementById('earningChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($monthlyLabels) !!},
                datasets: [{
                    label: 'Gains ($)',
                    data: {!! json_encode($monthlyData) !!},
                    backgroundColor: '#1d3557',
                    borderRadius: 8
                }, {
                    label: 'Gains Admin (10%)',
                    data: {!! json_encode($adminEarnings) !!},
                    backgroundColor: '#e63946',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#1d3557',
                        titleColor: '#fff',
                        bodyColor: '#fff'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Navigation SPA
        const links = document.querySelectorAll(".sidebar a[href^='#']");
        const sections = document.querySelectorAll(".content-section");

        links.forEach(link => {
            link.addEventListener("click", e => {
                e.preventDefault();
                const id = link.getAttribute("href").substring(1);
                sections.forEach(section => {
                    section.classList.remove("active-section");  /*hide all section by removing the active_section*/
                });
                document.getElementById(id).classList.add("active-section");
            });
        });
    </script>
    @stack('scripts')
</body>

</html>
