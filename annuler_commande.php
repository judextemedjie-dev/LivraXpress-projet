<?php
session_start();

// Connexion à la base
try {
    $pdo = new PDO("mysql:host=localhost;dbname=delivery_platform;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ Erreur de connexion : " . $e->getMessage());
}

// Vérifier si les données sont envoyées
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_id'], $_POST['service_type'])) {
    $request_id = intval($_POST['request_id']);
    $service_type = $_POST['service_type'];
    $reason = !empty($_POST['reason']) ? $_POST['reason'] : null;

    // Déterminer la table selon le type de service
    switch ($service_type) {
        case 'shopping':
            $table = 'shopping_requests';
            break;
        case 'delivery':
            $table = 'delivery_requests';
            break;
        case 'transport':
            $table = 'transport_requests';
            break;
        default:
            echo "<script>alert('❌ Type de service inconnu.'); window.history.back();</script>";
            exit;
    }

    try {
        // Mettre à jour le statut en "annulé"
        $sql = "UPDATE $table SET status = 'annulé', reason = :reason WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':reason' => $reason,
            ':id' => $request_id
        ]);

        // Message de confirmation
        echo "<script>alert('✅ Commande #$request_id annulée avec succès.'); window.location.href='mes_commandes.php';</script>";
        exit;

    } catch (PDOException $e) {
        echo "<script>alert('❌ Erreur lors de l\\'annulation : " . $e->getMessage() . "'); window.history.back();</script>";
        exit;
    }
} else {
    echo "<script>alert('❌ Requête invalide.'); window.history.back();</script>";
    exit;
}
?>
