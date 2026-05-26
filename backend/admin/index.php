<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Contact.php';
require_once __DIR__ . '/../models/Menu.php';

$contact = new Contact($conn);
$menu = new Menu($conn);

$total_messages = $contact->getCount();
$recent_messages = $contact->getAll(5);

$page_title = 'Admin Dashboard';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Café Lumière</title>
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
        .dashboard-header {
            background-color: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .stat-card {
            background-color: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-card h3 {
            color: #2c3e50;
        }
        .stat-card .number {
            font-size: 32px;
            color: #f39c12;
            font-weight: bold;
        }
        .table-container {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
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
                <a href="index.php" class="active">Dashboard</a>
                <a href="messages.php">Messages de contact</a>
                <a href="menu.php">Gérer le Menu</a>
                <a href="users.php">Utilisateurs</a>
                <a href="../../accueil.html">Retour au site</a>
                <a href="logout.php">Déconnexion</a>
            </div>

            <!-- Main Content -->
            <div class="col-md-9">
                <div class="dashboard-header">
                    <h2>Dashboard Admin</h2>
                    <p>Bienvenue, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
                </div>

                <!-- Statistics -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="stat-card">
                            <h3>Messages de contact</h3>
                            <div class="number"><?php echo $total_messages; ?></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <h3>Articles du menu</h3>
                            <div class="number"><?php echo count($menu->getAll()); ?></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <h3>Date</h3>
                            <div class="number"><?php echo date('d/m/Y'); ?></div>
                        </div>
                    </div>
                </div>

                <!-- Recent Messages -->
                <div class="table-container">
                    <h3>Messages récents</h3>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Sujet</th>
                                <th>Date</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_messages as $msg): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($msg['name']); ?></td>
                                <td><?php echo htmlspecialchars($msg['email']); ?></td>
                                <td><?php echo htmlspecialchars($msg['subject']); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($msg['created_at'])); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $msg['status'] === 'new' ? 'primary' : 'success'; ?>">
                                        <?php echo $msg['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="messages.php?id=<?php echo $msg['id']; ?>" class="btn btn-sm btn-primary">Voir</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
