<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LivraXpress</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="./font/bootstrap-icons.css">
</head>
<body>

<!-- ✅ NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">LivraXpress</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
      <ul class="navbar-nav mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="./livra.php">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="A propos.php">A propos</a></li>
        <li class="nav-item"><a class="nav-link active" href="Service.php">Services</a></li>
        <!-- <li class="nav-item"><a class="nav-link" href="Contact.html">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="livreur_dashboard.php">Dashboard livreur</a></li> -->
        <li class="nav-item"> <a class="nav-link text-danger" href="logout.php">Déconnexion</a> </li>
      </ul>
    </div>
  </div>
</nav>

<!-- ✅ ENTÊTE -->
<header class="bg-primary text-white text-center py-5">
  <div class="container">
    <h2 class="display-6">Services Uniques</h2>
  </div>
</header>

<!-- ✅ Livraison Express -->
<section class="container py-5">
  <div class="row align-items-center">
    <div class="col-md-6 mb-4 mb-md-0">
      <img src="./image/LiScreenshot_20240824-180215.png" class="img-fluid rounded" alt="Livraison Express">
    </div>
    <div class="col-md-6">
      <h2><u>Livraison</u> Express</h2>
      <p>Avec notre service de Livraison Express, vos colis arrivent à destination rapidement et en toute sécurité. Vous nʼavez plus à vous soucier des retards. Nous nous occupons de tout pour vous !</p>
      <p>Nos livreurs sont formés et fiables, prêts à prendre en charge vos envois. Que ce soit pour un petit paquet ou une grande commande, nous avons la solution parfaite pour répondre à vos besoins.</p>
      <p>Suivi en temps réel, messagerie interne, options flexibles… notre service est là pour rendre votre expérience simple et agréable.</p>
      <a href="#" class="btn btn-success mt-3">Essayez Maintenant</a>
    </div>
  </div>
</section>

<!-- ✅ Achat Simplifié -->
<section class="container py-5">
  <div class="row align-items-center flex-md-row-reverse">
    <div class="col-md-6 mb-4 mb-md-0">
      <img src="./image/pexels-kindelmedia-6994261.jpg" class="img-fluid rounded" alt="Achat Simplifié">
    </div>
    <div class="col-md-6">
      <h2><u>Achat</u> Simplifié</h2>
      <p>Nous faisons vos courses à votre place ! Dites-nous ce dont vous avez besoin, et notre équipe se chargera de tout pour vous, en respectant votre budget et vos préférences.</p>
      <p>Courses alimentaires, articles spécifiques, discussion directe avec nos acheteurs, qualité garantie… vous n’avez plus à vous déplacer.</p>
      <p>Profitez d’une expérience sans stress avec notre service d’Achat Simplifié.</p>
      <a href="#" class="btn btn-primary mt-3">Commencez Ici</a>
    </div>
  </div>
</section>

<!-- ✅ Accompagnement Personnalisé -->
<section class="container py-5">
  <div class="row align-items-center">
    <div class="col-md-6 mb-4 mb-md-0">
      <img src="./image/LScreenshot_20240823-062005.png" class="img-fluid rounded" alt="Accompagnement">
    </div>
    <div class="col-md-6">
      <h2><u>Accompagnement</u> Personnalisé</h2>
      <p>Vous bénéficiez dʼune aide sur mesure pour vos déplacements ou vos activités quotidiennes. Nos accompagnateurs fiables vous assurent une expérience agréable et sécurisée.</p>
      <p>Choisissez votre accompagnateur, discutez de vos attentes, et profitez d’un service de qualité, adapté à vos besoins.</p>
      <a href="#" class="btn btn-warning mt-3">Rejoignez-Nous</a>
    </div>
  </div>
</section>

<!-- ✅ Engagement final -->
<section class="container text-center py-5">
  <h2 class="mb-3">Notre priorité est de rendre votre vie plus</h2>
  <p class="text-muted">facile avec des services fiables et de qualité.</p>
  <a href="#" class="btn btn-dark mt-3">Choisissez-nous</a>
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
