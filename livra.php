<?php
session_start();

// Vérification si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Récupération des informations utilisateur
$fullname = $_SESSION['fullname'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LivraXpress</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="./font/bootstrap-icons.css">
  <link rel="icon" href="image/tof.jpg" type="image/png">
</head>
<body>

<!-- ✅ NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">LivraXpress</a>
    <span class="navbar-text">Bienvenue, <?php echo htmlspecialchars($fullname); ?> !</span>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
      <ul class="navbar-nav mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="./livra.php">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="./A propos.php">A propos</a></li>
        <li class="nav-item"><a class="nav-link" href="Service.php">Services</a></li>
        <!-- <li class="nav-item"><a class="nav-link" href="livreur_dashboard.php">Dashboard livreur</a></li> -->
        <li class="nav-item"> <a class="nav-link text-danger" href="logout.php">Déconnexion</a> </li>
      </ul>
      <div class="d-flex ms-3">
        <a class="nav-link" href="#"><i class="bi bi-telephone-fill"></i></a>
        <a class="nav-link" href="https://wa.me/237672424118?text=Bonjour,%20je%20souhaite%20obtenir%20plus%20d'informations" target="_blank"><i class="bi bi-whatsapp"></i></a>
      </div>
    </div>
  </div>
</nav>

<!-- ✅ ENTÊTE -->
<header class="bg-primary text-white text-center py-5">
  <div class="container">
    <h1 class="display-5">Votre Solution de<br>Livraison et Services<br>Simplifiée!</h1>
    <p class="lead">Découvrez une plateforme qui facilite vos livraisons, achats et accompagnements, tout en restant connecté avec nos livreurs!</p>
    <a href="#stats" class="btn btn-light mt-3">Commencez Maintenant!</a>
  </div>
</header>

<!-- ✅ STATISTIQUES -->
<section id="stats" class="container py-5 text-center">
  <div class="row g-4">
    <div class="col-md-3">
      <h2>Confiance<br>Partagée!</h2>
    </div>
    <div class="col-md-3">
      <h2>1M+</h2>
      <p>Les clients visitent par mois</p>
    </div>
    <div class="col-md-3">
      <h2>93%</h2>
      <p>Taux de satisfaction de nos clients</p>
    </div>
    <div class="col-md-3">
      <h2>4,9</h2>
      <p>Les clients d'Arivage notent sur 5.00!</p>
    </div>
  </div>
</section>

<!-- ✅ PARTIE II : Notre Histoire -->
<section class="container py-5">
  <div class="row align-items-center">
    <div class="col-md-6 mb-4 mb-md-0">
      <img src="./image/S.creenshot_20241227-072108.png" class="img-fluid rounded" alt="Notre histoire">
    </div>
    <div class="col-md-6">
      <h2 class="mb-3">Notre Histoire et<br>Engagement envers Vous!</h2>
      <p>Chez nous, chaque livraison compte! Nous avons créé cette plateforme pour répondre aux besoins de votre vie quotidienne. Notre histoire débute avec une simple idée : rendre les services de livraison accessibles et simples pour tous. Nous croyons en la connexion entre les utilisateurs et les livreurs. Notre objectif est de vous offrir une expérience fluide, où vous pouvez facilement choisir un livreur, attribuer des tâches et communiquer directement. Avec nous, vous nʼêtes jamais seul. Ensemble, nous redéfinissons la manière dont vous gérez vos livraisons et vos achats!</p>
      <a href="#services" class="btn btn-success mt-3">Rejoignez-Nous!</a>
    </div>
  </div>
</section>

<!-- ✅ PARTIE III : Services -->
<section class="container py-5 text-center" id="services">
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body bg-dark text-white d-flex flex-column justify-content-center">
          <h5 class="card-title">Achats Faciles</h5>
          <a href="commande_course.php" class="btn btn-light mt-2">Accéder</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body bg-dark text-white d-flex flex-column justify-content-center">
          <h5 class="card-title">Livraison Rapide</h5>
          <a href="Demande_de_Livraison.php" class="btn btn-light mt-2">Accéder</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body bg-dark text-white d-flex flex-column justify-content-center">
          <h5 class="card-title">Accompagnement</h5>
          <a href="reserver_un_transport.php" class="btn btn-light mt-2">Accéder</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ✅ PARTIE IV : Nos Livreurs -->
<section class="container py-5 text-center">
  <h2 class="mb-5">Nos Livreurs !</h2>
  <div class="row g-4">
    <div class="col-md-6">
      <div class="card h-100 shadow-sm">
        <img src="./image/Annotation 2024--05 115000.jpg" class="card-img-top img-fluid" alt="Livreur A">
        <div class="card-body">
          <p><strong>Nom :</strong> <span>Leitseu</span></p>
          <p><strong>Spécialité :</strong> <span>Livreur</span></p>
          <p><strong>Type de permis :</strong> <span>A</span></p>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card h-100 shadow-sm">
        <img src="./image/Screenshot_20241227-071618.png" class="card-img-top img-fluid" alt="Livreur C">
        <div class="card-body">
          <p><strong>Nom :</strong> <span>Leitseu</span></p>
          <p><strong>Spécialité :</strong> <span>Livreur</span></p>
          <p><strong>Type de permis :</strong> <span>C</span></p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ✅ PARTIE V : Astuces / Témoignages / Nouveautés -->
<section class="container py-5 text-center">
  <div class="row g-4">
    <!-- Astuces Utiles -->
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <img src="./image/Screenshot_20241227-071432.png" class="card-img-top img-fluid" alt="Astuces">
        <div class="card-body">
          <p class="text-muted">Astuces Utiles</p>
          <h5 class="card-title">Comment Choisir le Bon Livreurs pour Vos Besoins Spécifiques? Suivez le Guide!</h5>
          <a href="https://fr.inxpress.com" class="btn btn-outline-primary mt-2">En Savoir Plus</a>
        </div>
      </div>
    </div>

    <!-- Histoires Clients -->
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <img src="./image/Annotation 2024-09-05 114058.jpg" class="card-img-top img-fluid" alt="Clients">
        <div class="card-body">
          <p class="text-muted">Histoires Clients</p>
          <h5 class="card-title">Découvrez Comment Nos Clients Ont Transformé Leur Vie avec Nos Services!</h5>
          <a href="https://www.unecuillerepourdoudou.com" class="btn btn-outline-primary mt-2">Lire Témoignages</a>
        </div>
      </div>
    </div>

    <!-- Nouveautés Plateforme -->
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <img src="./image/Screenshot_20241227-072002.png" class="card-img-top img-fluid" alt="Nouveautés">
        <div class="card-body">
          <p class="text-muted">Nouveautés Plateforme</p>
          <h5 class="card-title">Les Dernières Améliorations de Notre Plateforme pour Mieux Vous Servir!</h5>
          <a href="#" class="btn btn-outline-primary mt-2">Voir Détails</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ✅ PARTIE VI : Comment nous pouvons vous aider -->
<section class="container py-5">
  <div class="row align-items-center">
    <div class="col-md-6 mb-4 mb-md-0">
      <h2 class="mb-3">Comment Nous Pouvons<br>Vous Aider à Réussir!</h2>
      <p>Nous sommes là pour vous simplifier la vie! Avec notre plateforme, vous bénéficiez de livraisons rapides, dʼachats faciles et dʼun accompagnement personnalisé. Faites confiance à notre équipe pour répondre à tous vos besoins!</p>
      <a href="#contact" class="btn btn-warning mt-3">Contactez-Nous!</a>
    </div>
    <div class="col-md-6">
      <img src="./image/Screenshot_20241227-072407.png" class="img-fluid rounded" alt="Aide">
    </div>
  </div>
</section>

<!-- ✅ PARTIE VII : Témoignage -->
<section class="bg-light py-5 text-center">
  <div class="container">
    <h2 class="mb-4">Témoignages Clients!</h2>
    <blockquote class="blockquote">
      <p class="mb-3">Jʼai utilisé cette plateforme pour mes livraisons et mes achats. Cʼest incroyablement facile et rapide! Les livreurs sont toujours disponibles et les communications sont claires. Cela a vraiment simplifié ma vie quotidienne. Je recommande vivement à tous ceux qui cherchent un service fiable!</p>
      <footer class="blockquote-footer">SOPHIE MARTIN</footer>
    </blockquote>
  </div>
</section>

<!-- ✅ PARTIE VIII : Engagement -->
<section class="container text-center py-5">
  <h2 class="mb-3">Nous nous engageons à offrir un service</h2>
  <p class="text-muted">exceptionnel à chaque client, chaque jour!</p>
  <a href="#contact" class="btn btn-dark mt-3">Rejoignez-Nous!</a>
</section>

<!-- ✅ FOOTER sur une seule ligne -->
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
<script src="script.js"></script>
</body>
</html>
