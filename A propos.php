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
        <li class="nav-item"><a class="nav-link active" href="A propos.php">A propos</a></li>
        <li class="nav-item"><a class="nav-link" href="Service.php">Services</a></li>
        <!-- <li class="nav-item"><a class="nav-link" href="livreur_dashboard.php">Dashboard livreur</a></li> -->
      <li class="nav-item"> <a class="nav-link text-danger" href="logout.php">Déconnexion</a> </li>
      </ul>
    </div>
  </div>
</nav>

<!-- ✅ ENTÊTE -->
<header class="bg-primary text-white text-center py-5">
  <div class="container">
    <h2 class="display-6">Livraison Facile</h2>
  </div>
</header>

<!-- ✅ PARTIE I -->
<section class="container py-5">
  <div class="row align-items-center">
    <div class="col-md-6 mb-4 mb-md-0">
      <img src="./image/Annotation 2024--05 115000.jpg" class="img-fluid rounded" alt="Partenaire">
    </div>
    <div class="col-md-6">
      <h2>Votre Partenaire de Confiance pour la Livraison</h2>
      <p>Chez nous, nous croyons que la vie doit être simple et agréable. Notre plateforme combine trois services essentiels : la livraison de colis, l’achat pour le compte du client, et l’accompagnement de personnes. Nous nous engageons à rendre chaque interaction facile et rapide. Grâce à notre messagerie interne, vous pouvez discuter directement avec nos livreurs. Nous sommes là pour vous aider à gagner du temps et à alléger vos tâches quotidiennes. Ensemble, faisons de chaque livraison une expérience positive et efficace !</p>
      <a href="#contact" class="btn btn-success mt-3">Rejoignez-Nous!</a>
    </div>
  </div>
</section>

<!-- ✅ PARTIE II -->
<section class="container py-5 text-center">
  <h2 class="mb-4">Notre Aventure Ensemble</h2>
  <p class="lead">Tout a commencé avec une simple idée : rendre la vie quotidienne plus facile. En voyant les défis de la livraison et des services, nous avons décidé dʼagir. Nous avons rassemblé une équipe passionnée pour créer une plateforme qui répond à tous vos besoins. Notre objectif est de créer des connexions solides entre les utilisateurs et les livreurs. Chaque étape de notre parcours a été marquée par lʼécoute et le désir dʼamélioration. Nous sommes fiers de notre évolution et de la communauté que nous avons bâtie. Ensemble, nous transformons chaque défi en opportunité. Rejoignez-nous et partagez cette aventure !</p>
  <a href="#engagement" class="btn btn-primary mt-3">Découvrez Plus</a>
</section>

<!-- ✅ PARTIE III -->
<section id="engagement" class="container py-5">
  <div class="row align-items-center">
    <div class="col-md-6">
      <h2>Nos Engagements</h2>
      <p>Nous croyons fermement en une approche centrée sur l’utilisateur. Chaque interaction est guidée par la confiance, la transparence et le respect. Nous nous engageons à offrir un service rapide et fiable, car votre temps est précieux. La communication facile est au cœur de notre plateforme, vous permettant de vous connecter directement avec nos livreurs. De plus, nous valorisons la sécurité et le soutien, pour que chaque expérience soit agréable. Ensemble, nous bâtissons un environnement où chacun se sent écouté et valorisé. Votre satisfaction est notre priorité !</p>
      <a href="#contact" class="btn btn-warning mt-3">Agir Maintenant</a>
    </div>
    <div class="col-md-6">
      <img src="./image/Screenshot_20241227-072407.png" class="img-fluid rounded" alt="Engagement">
    </div>
  </div>
</section>

<!-- ✅ PARTIE IV -->
<section class="container text-center py-5">
  <h2 class="mb-3">Choisir notre service, cʼest opter pour la</h2>
  <p class="text-muted">simplicité et la fiabilité à chaque livraison.</p>
  <a href="#contact" class="btn btn-dark mt-3">Choisissez-nous</a>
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
