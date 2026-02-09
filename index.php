<?php
// Configuration de la base de données
$host = 'localhost';
$dbname = 'delivery_platform';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];

    try {
        $sql = "SELECT id, fullname, password, role FROM users WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['email'] = $email;
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'livreur') {
                $_SESSION['livreur_id'] = $user['id'];
                header('Location: livreur_dashboard.php');
            } elseif ($user['role'] === 'admin') {
                $_SESSION['admin_id'] = $user['id'];
                header('Location: admin_dashboard.php');
            } else {
                header('Location: livra.php');
            }
            exit;
        } else {
            $error = "❌ Email ou mot de passe incorrect.";
        }
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - LivraXpress</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .defilement {
            overflow: hidden;
            white-space: nowrap;
            background-color: #e3f2fd;
            padding: 10px 0;
        }
        .defilement span {
            display: inline-block;
            animation: defile 40s linear infinite;
            color: #2c3e50;
            font-size: 1.5rem;
            padding-left: 100%;
        }
        @keyframes defile {
            from {
                transform: translateX(0);
            }
            to {
                transform: translateX(-100%);
            }
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="defilement mb-4 text-center">
            <span>
                Bienvenue sur notre Application web LivraXpress — Votre Solution de Livraison et Services Simplifiée!
            </span>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title text-center text-primary mb-4">CONNEXION</h5>
                        <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
                        <form action="" method="POST">
                            <div class="mb-3">
                                <label for="email" class="form-label">E-mail :</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Mot de passe :</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary">Se connecter</button>
                            </div>

                            <p class="text-center">
                                Pas encore de compte ? <a href="register.php">S'inscrire</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
