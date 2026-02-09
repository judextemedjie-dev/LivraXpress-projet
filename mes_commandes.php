<?php
session_start();

// Vérifier si le client est connecté
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('❌ Vous devez être connecté pour voir vos commandes.'); window.location.href = 'login.php';</script>";
    exit;
}

$client_id = $_SESSION['user_id'];

// Connexion à la base de données
try {
    $pdo = new PDO("mysql:host=localhost;dbname=delivery_platform;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Récupérer les commandes en cours du client
$sql = "
    SELECT id, 'shopping' AS service_type, status FROM shopping_requests WHERE client_id = ? AND status NOT IN ('livré', 'annulé')
    UNION
    SELECT id, 'delivery' AS service_type, status FROM delivery_requests WHERE client_id = ? AND status NOT IN ('livré', 'annulé')
    UNION
    SELECT id, 'transport' AS service_type, status FROM transport_requests WHERE client_id = ? AND status NOT IN ('livré', 'annulé')
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$client_id, $client_id, $client_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mes commandes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="./font/bootstrap-icons.css">
</head>
<body class="d-flex flex-column min-vh-100">

<!-- ✅ NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">LivraXpress</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
      <ul class="navbar-nav mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="commande_course.php">Achats</a></li>
        <li class="nav-item"><a class="nav-link" href="Demande_de_Livraison.php">Livraison</a></li>
        <li class="nav-item"><a class="nav-link" href="reserver_un_transport.php">Réservation</a></li>
        <li class="nav-item"><a class="nav-link active" href="mes_commandes.php">Annuler commandes</a></li>
        <li class="nav-item"> <a class="nav-link text-danger" href="logout.php">Déconnexion</a> </li>
      </ul>
    </div>
  </div>
</nav>

<main class="flex-grow-1">
  <!-- ✅ TITRE -->
  <header class="bg-primary text-white text-center py-5">
    <div class="container">
      <h2 class="display-6">Mes commandes en cours</h2>
    </div>
  </header>

  <!-- ✅ TABLEAU DES COMMANDES -->
  <section class="container py-5">
    <?php if (empty($orders)): ?>
      <div class="alert alert-warning text-center">❌ Aucune commande en cours.</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle">
          <thead class="table-dark">
            <tr>
              <th>ID Commande</th>
              <th>Type de Service</th>
              <th>Statut</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
              <td><?= htmlspecialchars($order['id']) ?></td>
              <td><?= ucfirst(htmlspecialchars($order['service_type'])) ?></td>
              <td><?= ucfirst(htmlspecialchars($order['status'])) ?></td>
              <td>
                <form action="annuler_commande.php" method="post" onsubmit="return confirm('Voulez-vous vraiment annuler cette commande ?');" class="d-flex flex-column flex-md-row gap-2">
                  <input type="hidden" name="request_id" value="<?= htmlspecialchars($order['id']) ?>">
                  <input type="hidden" name="service_type" value="<?= htmlspecialchars($order['service_type']) ?>">
                  <input type="text" name="reason" class="form-control" placeholder="Raison (optionnel)">
                  <button type="submit" class="btn btn-danger">Annuler</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>
</main>

<!-- ✅ FOOTER collé en bas -->
<footer class="bg-light py-4 mt-auto">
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
