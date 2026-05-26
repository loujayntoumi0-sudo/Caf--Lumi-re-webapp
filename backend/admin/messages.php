<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Contact.php';

$contact = new Contact($conn);
$message_id = isset($_GET['id']) ? intval($_GET['id']) : null;
$message = null;

if ($message_id) {
    $message = $contact->getById($message_id);
    
    // Mark as read
    if ($message && $message['status'] === 'new') {
        $contact->updateStatus($message_id, 'read');
    }
}

$messages = $contact->getAll(50);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Admin Café Lumière</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            background-color: #2c3e50;
            min-height: 100vh;
            padding: 20px;
        }
        .sidebar a {
            color: #ecf0f1;
            text-decoration: none;
            display: block;
            padding: 10px 0;
            border-bottom: 1px solid #34495e;
        }
        .sidebar a:hover {
            color: #f39c12;
        }
        .sidebar a.active {
            color: #f39c12;
            border-left: 3px solid #f39c12;
            padding-left: 10px;
        }
        .content-area {
            padding: 20px;
        }
        .message-detail {
            background: white;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .message-item {
            background: white;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .message-item:hover {
            background: #f8f9fa;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .message-item.unread {
            border-left: 4px solid #f39c12;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 sidebar">
                <h4 style="color: #ecf0f1; margin-bottom: 30px;">☕ Café Lumière</h4>
                <h5 style="color: #bdc3c7;">Admin Menu</h5>
                <a href="index.php">Dashboard</a>
                <a href="messages.php" class="active">Messages de contact</a>
                <a href="menu.php">Gérer le Menu</a>
                <a href="users.php">Utilisateurs</a>
                <a href="../../accueil.html">Retour au site</a>
                <a href="logout.php">Déconnexion</a>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 content-area">
                <h2>Messages de contact</h2>

                <div class="row">
                    <!-- Messages List -->
                    <div class="col-md-5">
                        <h4>Liste des messages</h4>
                        <?php foreach ($messages as $msg): ?>
                        <div class="message-item <?php echo $msg['status'] === 'new' ? 'unread' : ''; ?>" 
                             onclick="window.location='messages.php?id=<?php echo $msg['id']; ?>'">
                            <strong><?php echo htmlspecialchars($msg['name']); ?></strong><br>
                            <small><?php echo htmlspecialchars($msg['subject']); ?></small><br>
                            <small style="color: #999;"><?php echo date('d/m/Y H:i', strtotime($msg['created_at'])); ?></small>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Message Detail -->
                    <div class="col-md-7">
                        <?php if ($message): ?>
                        <div class="message-detail">
                            <h4><?php echo htmlspecialchars($message['subject']); ?></h4>
                            <p><strong>De:</strong> <?php echo htmlspecialchars($message['name']); ?> (<?php echo htmlspecialchars($message['email']); ?>)</p>
                            <p><strong>Date:</strong> <?php echo date('d/m/Y H:i', strtotime($message['created_at'])); ?></p>
                            <hr>
                            <p><?php echo nl2br(htmlspecialchars($message['message'])); ?></p>
                            <hr>
                            <a href="mailto:<?php echo htmlspecialchars($message['email']); ?>" class="btn btn-primary">Répondre</a>
                        </div>
                        <?php else: ?>
                        <div class="message-detail">
                            <p style="color: #999;">Sélectionnez un message pour voir les détails</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
