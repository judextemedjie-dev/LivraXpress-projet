<?php
// Connexion à la base de données
$pdo = new PDO("mysql:host=localhost;dbname=delivery_platform;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Récupérer la liste des clients
$sql = "SELECT id, fullname FROM users WHERE role = 'client'";
$stmt = $pdo->query($sql);
$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Demande de Livraison</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="./font/bootstrap-icons.css">
</head>
<body>

<!-- ✅ NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm mb-4">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">LivraXpress</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
      <ul class="navbar-nav mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="./livra.php">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="commande_course.php">Achats</a></li>
        <li class="nav-item"><a class="nav-link active" href="Demande_de_Livraison.php">Livraison</a></li>
        <li class="nav-item"><a class="nav-link" href="reserver_un_transport.php">Réservation</a></li>
        <li class="nav-item"><a class="nav-link" href="mes_commandes.php">Annuler commandes</a></li>
        <li class="nav-item"> <a class="nav-link text-danger" href="logout.php">Déconnexion</a> </li>
      </ul>
      <div class="d-flex ms-3">
        <a class="nav-link" href="#"><i class="bi bi-telephone-fill"></i></a>
        <a class="nav-link" href="#"><i class="bi bi-whatsapp"></i></a>
      </div>
    </div>
  </div>
</nav>

<!-- ✅ FORMULAIRE -->
<section class="container py-5">
  <h2 class="mb-4 text-center">Demande de Livraison</h2>
  <form action="submit_delivery.php" method="POST" class="row g-3">
    <input type="hidden" name="action" value="submit_order">

    <div class="col-md-6">
      <label for="client_id" class="form-label">Nom du Client :</label>
      <select id="client_id" name="client_id" class="form-select" required>
        <option value="">-- Sélectionner un client --</option>
        <?php foreach ($clients as $client) : ?>
          <option value="<?= htmlspecialchars($client['id']) ?>">
            <?= htmlspecialchars($client['fullname']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-md-6">
      <label for="pickup_address" class="form-label">Adresse de Ramassage :</label>
      <input type="text" id="pickup_address" name="pickup_address" class="form-control" required>
    </div>

    <div class="col-md-6">
      <label for="delivery_address" class="form-label">Adresse de Livraison :</label>
      <input type="text" id="delivery_address" name="delivery_address" class="form-control" required>
    </div>

    <div class="col-md-6">
      <label for="delivery_time" class="form-label">Heure de Livraison :</label>
      <input type="datetime-local" id="delivery_time" name="delivery_time" class="form-control" required>
    </div>

    <div class="col-12">
      <label for="product_description" class="form-label">Description du Produit :</label>
      <textarea id="product_description" name="product_description" class="form-control" rows="4" required></textarea>
    </div>

    <div class="col-12 text-center mt-4">
      <button type="submit" class="btn btn-success px-5">Soumettre la Demande</button>
    </div>
  </form>
</section>

<!-- ✅ FOOTER sur une ligne -->
<footer class="bg-light py-4 mt-5">
  <div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center text-center text-md-start gap-3">
      <h5 class="fw-bold mb-0">LivraXpress</h5>
      <a href="mailto:samueltemedjie@gmail.com" class="text-decoration-none">samueltemedjie@gmail.com</a>
      <a href="tel:+237692828436" class="text-decoration-none">692828436</a>
      <span>Douala <strong>Logbessou</strong></span>
      <span class="text-muted">&copy; 2025 LivraXpress</span>
    </div>
  </div>
</footer>

<!-- ✅ Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
