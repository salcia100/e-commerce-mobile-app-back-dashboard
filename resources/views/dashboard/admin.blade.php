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
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .content-section {
      display: none;
    }

    .active-section {
      display: block;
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
      <a href="#categories">🛍️ Categories</a>
      <a href="#commentaires">💬 comments</a>
      <a href="#messages">📨 Messages</a>
      <a href="#parametres">⚙️ Setting</a>
    </div>
    <div>
      <a href="#">🚪 Log out</a>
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
          <p>{{$userCount}}</p>
        </div>
        <div class="card">
          <h3>Orders</h3>
          <p>3,200</p>
        </div>
        <div class="card">
          <h3>Products</h3>
          <p>{{$productCount}}</p>
        </div>
        <div class="card">
          <h3>Total sales</h3>
          <p>$45,700</p>
        </div>
      </div>
      <canvas id="earningChart" height="100"></canvas>
    </div>

    <div id="utilisateurs" class="content-section">
      @include('dashboard.users', ['users' => $users])
    </div>

    <div id="produits" class="content-section">
        @include('dashboard.products', ['products' => $products])
    </div>

    <div id="commandes" class="content-section">
      <h2>🧾 Commandes</h2>
      <p>Historique des commandes ici...</p>
    </div>

    <div id="categories" class="content-section">
        <h2>🛍️ Catégories</h2>
        <p>Gestion des catégories ici...</p>
    </div>

    <div id="commentaires" class="content-section">
      <h2>💬 Commentaires</h2>
      <p>Liste des commentaires ici...</p>
    </div>

    <div id="messages" class="content-section">
      <h2>📨 Messages</h2>
      <p>Messages des utilisateurs ici...</p>
    </div>

    <div id="parametres" class="content-section">
      <h2>⚙️ Paramètres</h2>
      <p>Réglages du compte ici...</p>
    </div>
  </main>

  <script>
    // Graphique Chart.js
    const ctx = document.getElementById('earningChart').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
          label: 'Gains ($)',
          data: [5000, 7000, 6000, 8000, 7500, 9000],
          backgroundColor: '#1d3557',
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
          section.classList.remove("active-section");
        });
        document.getElementById(id).classList.add("active-section");
      });
    });

  </script>
    @stack('scripts')
</body>
</html>
