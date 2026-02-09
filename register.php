<?php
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
    $fullname = htmlspecialchars(trim($_POST['fullname']));
    $prenom = htmlspecialchars(trim($_POST['Prenom']));
    $number = trim($_POST['number']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $role = htmlspecialchars($_POST['role']);

    if (!preg_match('/^\d{9}$/', $number)) {
        $_SESSION['error'] = "❌ Le numéro de téléphone doit contenir exactement 9 chiffres.";
        header('Location: register.php');
        exit;
    }

    if (!preg_match('/^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', $password)) {
        $_SESSION['error'] = "❌ Le mot de passe doit contenir au moins 8 caractères, une majuscule, un chiffre et un caractère spécial.";
        header('Location: register.php');
        exit;
    }

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);

    if ($stmt->rowCount() > 0) {
        $_SESSION['error'] = "❌ Cet email est déjà utilisé. Veuillez vous connecter.";
        header('Location: index.php');
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO users (fullname, prenom, number, email, password, role)
                VALUES (:fullname, :prenom, :number, :email, :password, :role)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':fullname' => $fullname,
            ':prenom' => $prenom,
            ':number' => $number,
            ':email' => $email,
            ':password' => $hashed_password,
            ':role' => $role
        ]);

        $_SESSION['success'] = "✅ Inscription réussie ! Vous pouvez maintenant vous connecter.";
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        $_SESSION['error'] = "❌ Erreur lors de l'inscription : " . $e->getMessage();
        header('Location: register.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - LivraXpress</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        #photoPreview {
            max-width: 100%;
            height: auto;
            display: none;
            margin-bottom: 10px;
        }
    </style>
    <script>
        function validateForm() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const number = document.getElementById('number').value;

            const passwordRegex = /^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
            if (!passwordRegex.test(password)) {
                alert("❌ Le mot de passe doit contenir au moins 8 caractères, une majuscule, un chiffre et un caractère spécial.");
                return false;
            }

            if (password !== confirmPassword) {
                alert("❌ Les mots de passe ne correspondent pas !");
                return false;
            }

            if (!/^\d{9}$/.test(number)) {
                alert("❌ Le numéro doit comporter exactement 9 chiffres.");
                return false;
            }

            return true;
        }

        function resizeImage(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const photoPreview = document.getElementById('photoPreview');
                    photoPreview.src = e.target.result;
                    photoPreview.style.display = "block";
                };
                reader.readAsDataURL(file);
            }
        }
    </script>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4 class="card-title text-center text-primary mb-4">INSCRIPTION</h4>

                        <?php if (isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
                        <?php endif; ?>
                        <?php if (isset($_SESSION['success'])): ?>
                            <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                        <?php endif; ?>

                        <form method="POST" onsubmit="return validateForm()">
                            <div class="mb-3 text-center">
                                <img id="photoPreview" alt="Image Preview">
                                <input type="file" class="form-control" onchange="resizeImage(event)">
                            </div>

                            <div class="mb-3">
                                <label for="fullname" class="form-label">Nom :</label>
                                <input type="text" name="fullname" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="Prenom" class="form-label">Prénom :</label>
                                <input type="text" name="Prenom" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="number" class="form-label">Téléphone :</label>
                                <input type="text" name="number" id="number" class="form-control" required maxlength="9">
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">E-mail :</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="role" class="form-label">Vous êtes :</label>
                                <select name="role" class="form-select" required>
                                    <option value="client">Client</option>
                                    <option value="livreur">Livreur</option>
                                    <option value="admin">Administrateur</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Mot de passe :</label>
                                <input type="password" name="password" id="password" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirmer le mot de passe :</label>
                                <input type="password" id="confirm_password" class="form-control" required>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-success">S'inscrire</button>
                            </div>

                            <p class="text-center">
                                Vous avez déjà un compte ? <a href="index.php">Se connecter</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>