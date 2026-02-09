<?php
session_start();

$pdo = new PDO("mysql:host=localhost;dbname=delivery_platform;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'livreur') {
    die("❌ Erreur : Vous devez être connecté en tant que livreur.");
}

$livreur_id = $_SESSION['user_id'];

$sql = "SELECT fullname, is_available FROM users WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$livreur_id]);
$livreur = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$livreur) {
    die("❌ Erreur : Livreur introuvable dans la base de données.");
}

$sql = "
    SELECT 'Achat' AS type, 'shopping' AS service_type, id, 
        CONCAT('Magasin préféré: ', preferred_store, ' | Adresse: ', client_address, ' | Liste des achats: ', shopping_list, ' | Heure de livraison: ', delivery_time) AS details, 
        status, created_at 
    FROM shopping_requests WHERE livreur_id = :livreur_id
    UNION 
    SELECT 'Livraison' AS type, 'delivery' AS service_type, id, 
        CONCAT('Adresse de départ: ', pickup_address, ' | Adresse de livraison: ', delivery_address, ' | Description: ', product_description, ' | Heure de livraison: ', delivery_time) AS details, 
        status, created_at 
    FROM delivery_requests WHERE livreur_id = :livreur_id
    UNION 
    SELECT 'Transport' AS type, 'transport' AS service_type, id, 
        CONCAT('Point de départ: ', pickup_location, ' | Destination: ', dropoff_location, ' | Type de transport: ', transport_type, ' | Heure de trajet: ', ride_time) AS details, 
        status, created_at 
    FROM transport_requests WHERE livreur_id = :livreur_id
    ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute(['livreur_id' => $livreur_id]);
$commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);

$is_available = $livreur['is_available'] ? 'Disponible' : 'Occupé';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tableau de bord Livreur</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<!-- ✅ EN-TÊTE -->
<header class="bg-dark text-white py-3">
  <div class="container d-flex justify-content-between align-items-center">
    <h1 class="h4">LivraXpress - Dashboard Livreur</h1>
    <nav>
      <a href="livreur_dashboard.php" class="text-white me-3 text-decoration-none">Dashboard</a>
      <a href="logout.php" class="text-white text-decoration-none">Se déconnecter</a>
    </nav>
  </div>
</header>

<main class="flex-grow-1">
  <div class="container py-5">
    <h2 class="mb-4">📦 Tableau de bord du livreur</h2>
    <p>Statut actuel : <strong><?= htmlspecialchars($is_available) ?></strong></p>

    <h3 class="mt-4">🚀 Commandes en cours</h3>
    <?php if (empty($commandes)): ?>
      <div class="alert alert-warning mt-3">Aucune commande assignée pour le moment.</div>
    <?php else: ?>
      <div class="table-responsive mt-3">
        <table class="table table-bordered table-hover align-middle">
          <thead class="table-dark">
            <tr>
              <th>Type</th>
              <th>Détails</th>
              <th>Statut</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($commandes as $commande): ?>
            <tr>
              <td><?= htmlspecialchars($commande['type']) ?></td>
              <td><?= htmlspecialchars($commande['details']) ?></td>
              <td><?= htmlspecialchars($commande['status']) ?></td>
              <td>
                <form action="update_status.php" method="POST" class="mb-2">
                  <input type="hidden" name="request_id" value="<?= htmlspecialchars($commande['id']) ?>">
                  <input type="hidden" name="livreur_id" value="<?= htmlspecialchars($livreur_id) ?>">
                  <input type="hidden" name="service_type" value="<?= htmlspecialchars($commande['service_type']) ?>">

                  <select name="status" class="form-select mb-2" onchange="this.nextElementSibling.style.display = this.value === 'annulé' ? 'block' : 'none';">
                    <option value="livré">Livré</option>
                    <option value="annulé">Annulé</option>
                  </select>

                  <textarea name="reason" class="form-control mb-2" placeholder="Raison d'annulation (optionnel)" style="display:none;"></textarea>
                  <button type="submit" class="btn btn-success">Mettre à jour</button>
                </form>

                <form action="generer_pdf.php" method="POST" target="_blank">
                  <input type="hidden" name="request_id" value="<?= htmlspecialchars($commande['id']) ?>">
                  <input type="hidden" name="service_type" value="<?= htmlspecialchars($commande['service_type']) ?>">
                  <button type="submit" class="btn btn-secondary">🖨️ Imprimer</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</main>

<!-- ✅ FOOTER collé en bas -->
<footer class="bg-light py-3 mt-auto">
  <div class="container text-center text-muted">
    &copy; 2025 LivraXpress — Tous droits réservés
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
