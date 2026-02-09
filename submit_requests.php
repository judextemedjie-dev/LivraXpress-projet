<?php
session_start();

// Connexion à la base
$pdo = new PDO("mysql:host=localhost;dbname=delivery_platform;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    try {
        // Trouver un livreur disponible
        $stmt = $pdo->query("SELECT id, fullname FROM users WHERE role = 'livreur' AND is_available = 1 LIMIT 1");
        $livreur = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$livreur) {
            echo "<script>alert('❌ Aucun livreur disponible pour le moment.'); window.history.back();</script>";
            exit;
        }

        $livreur_id = $livreur['id'];
        $livreur_name = $livreur['fullname'];

        if ($action === 'submit_order') {
            $sql = "INSERT INTO shopping_requests (client_id, livreur_id, client_address, shopping_list, preferred_store, delivery_time, status) 
                    VALUES (:client_id, :livreur_id, :client_address, :shopping_list, :preferred_store, :delivery_time, 'en attente')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':client_id' => $_POST['client_id'],
                ':livreur_id' => $livreur_id,
                ':client_address' => $_POST['client_address'],
                ':shopping_list' => $_POST['shopping_list'],
                ':preferred_store' => $_POST['preferred_store'],
                ':delivery_time' => $_POST['delivery_time']
            ]);
            echo "<script>alert('✅ Commande enregistrée et affectée au livreur : $livreur_name'); window.location.href='mes_commandes.php';</script>";
            exit;
        }

        if ($action === 'submit_delivery') {
            $sql = "INSERT INTO delivery_requests (client_id, livreur_id, pickup_address, delivery_address, product_description, delivery_time, status) 
                    VALUES (:client_id, :livreur_id, :pickup_address, :delivery_address, :product_description, :delivery_time, 'en attente')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':client_id' => $_POST['client_id'],
                ':livreur_id' => $livreur_id,
                ':pickup_address' => $_POST['pickup_address'],
                ':delivery_address' => $_POST['delivery_address'],
                ':product_description' => $_POST['product_description'],
                ':delivery_time' => $_POST['delivery_time']
            ]);
            echo "<script>alert('✅ Livraison enregistrée et affectée au livreur : $livreur_name'); window.location.href='mes_commandes.php';</script>";
            exit;
        }

        if ($action === 'submit_transport') {
            $sql = "INSERT INTO transport_requests (client_id, livreur_id, pickup_location, dropoff_location, transport_type, ride_time, status) 
                    VALUES (:client_id, :livreur_id, :pickup_location, :dropoff_location, :transport_type, :ride_time, 'en attente')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':client_id' => $_POST['client_id'],
                ':livreur_id' => $livreur_id,
                ':pickup_location' => $_POST['pickup_location'],
                ':dropoff_location' => $_POST['dropoff_location'],
                ':transport_type' => $_POST['transport_type'],
                ':ride_time' => $_POST['ride_time']
            ]);
            echo "<script>alert('✅ Transport réservé et affecté au livreur : $livreur_name'); window.location.href='mes_commandes.php';</script>";
            exit;
        }

    } catch (PDOException $e) {
        echo "<script>alert('❌ Erreur lors de l\\'enregistrement : " . $e->getMessage() . "'); window.history.back();</script>";
        exit;
    }
}
?>
