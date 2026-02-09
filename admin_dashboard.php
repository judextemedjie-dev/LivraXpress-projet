<?php
require '../config/config.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tableau de Bord - Admin</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    * {
      box-sizing: border-box;
    }
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      display: flex;
      min-height: 100vh;
      flex-direction: row;
      background: #f4f4f4;
    }

    .sidebar {
      width: 250px;
      background: #333;
      color: white;
      height: 100vh;
      padding: 20px;
      flex-shrink: 0;
    }

    .sidebar h2 {
      text-align: center;
    }

    .sidebar nav ul {
      list-style: none;
      padding: 0;
    }

    .sidebar nav ul li {
      padding: 15px;
      text-align: center;
    }

    .sidebar nav ul li a {
      color: white;
      text-decoration: none;
      display: block;
    }

    .sidebar nav ul li a:hover {
      background: #575757;
    }

    .main-wrapper {
      display: flex;
      flex-direction: column;
      flex-grow: 1;
      min-height: 100vh;
    }

    .main-content {
      flex-grow: 1;
      padding: 20px;
    }

    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: white;
      padding: 15px;
      border-bottom: 2px solid #ddd;
    }

    .stats {
      display: flex;
      gap: 20px;
      margin-top: 20px;
      flex-wrap: wrap;
    }

    .stat-card {
      background: white;
      padding: 20px;
      flex: 1;
      text-align: center;
      border-radius: 8px;
      box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
      min-width: 200px;
    }

    .chart-section, .transactions {
      background: white;
      padding: 20px;
      margin-top: 20px;
      border-radius: 8px;
      box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
    }

    .transactions table {
      width: 100%;
      border-collapse: collapse;
    }

    .transactions th, .transactions td {
      padding: 10px;
      border-bottom: 1px solid #ddd;
      text-align: left;
    }

    footer {
      background: #eee;
      padding: 15px;
      text-align: center;
      font-size: 0.9rem;
      color: #333;
      border-top: 1px solid #ccc;
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <aside class="sidebar">
    <h2>Admin - Dashboard</h2>
    <nav>
      <ul>
        <li><a href="#">Tableau de bord</a></li>
        <li><a href="annuler_commande.php">Commandes</a></li>
        <li><a href="livreur_dashboard.php">Livreurs</a></li>
        <li><a href="clients.php">Clients</a></li>
        <li><a href="#">Paramètres</a></li>
        <!-- <li><a href="logout.php">Séconnecter</a></li> -->
        <li class="nav-item"> <a class="nav-link text-danger" href="logout.php">Déconnexion</a> </li>
      </ul>
    </nav>
  </aside>

  <!-- Contenu principal + footer -->
  <div class="main-wrapper">
    <main class="main-content">
      <header>
        <h1>Tableau de bord</h1>
        <div class="user-info">👤 Admin</div>
      </header>

      <!-- Statistiques -->
      <section class="stats">
        <div class="stat-card">
          <h3>Commandes en attente</h3>
          <p id="pendingOrders">0</p>
        </div>
        <div class="stat-card">
          <h3>Commandes livrées</h3>
          <p id="completedOrders">0</p>
        </div>
        <div class="stat-card">
          <h3>Livreurs disponibles</h3>
          <p id="availableDrivers">0</p>
        </div>
      </section>

      <!-- Graphique -->
      <section class="chart-section">
        <canvas id="deliveriesChart"></canvas>
      </section>

      <!-- Transactions récentes -->
      <section class="transactions">
        <h2>Transactions récentes</h2>
        <table>
          <thead>
            <tr>
              <th>Date</th>
              <th>Client</th>
              <th>Adresse</th>
              <th>Livreur</th>
              <th>Statut</th>
            </tr>
          </thead>
          <tbody id="transactionsTable">
            <!-- Les données seront ajoutées ici via AJAX -->
          </tbody>
        </table>
      </section>
    </main>

    <!-- Footer collé en bas -->
    <footer>
      &copy; 2025 LivraXpress — Tous droits réservés
    </footer>
  </div>

  <script src="../js/dashboard.js"></script>
</body>
</html>
