<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/User.php';

$userModel = new User($conn);
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user_id'])) {
    $deleteId = intval($_POST['delete_user_id']);
    if ($deleteId === intval($_SESSION['user_id'])) {
        $message = 'Vous ne pouvez pas supprimer votre propre compte.';
    } else {
        if ($userModel->delete($deleteId)) {
            $message = 'Utilisateur supprimé avec succès.';
        } else {
            $message = 'Impossible de supprimer cet utilisateur.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head:
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Utilisateurs - Admin Café Lumière</title>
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
                <a href="messages.php">Messages de contact</a>
                <a href="menu.php">Gérer le Menu</a>
                <a href="users.php" class="active">Utilisateurs</a>
                <a href="../../accueil.html">Retour au site</a>
                <a href="logout.php">Déconnexion</a>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 content-area">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h2>Gestion des utilisateurs</h2>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">+ Ajouter un utilisateur</button>
                </div>

                <?php if (!empty($message)): ?>
                    <div class="alert alert-info" role="alert">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom d'utilisateur</th>
                                <th>Email</th>
                                <th>Rôle</th>
                                <th>Date de création</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT id, username, email, role, created_at FROM users ORDER BY created_at DESC";
                            $result = $conn->query($query);
                            
                            if ($result && $result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . $row['id'] . "</td>";
                                    echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                    echo "<td><span class='badge bg-" . ($row['role'] === 'admin' ? 'success' : 'primary') . "'>" . $row['role'] . "</span></td>";
                                    echo "<td>" . date('d/m/Y H:i', strtotime($row['created_at'])) . "</td>";
                                    echo "<td>";
                                    if ($row['id'] !== intval($_SESSION['user_id'])) {
                                        echo "<form method='POST' style='display:inline' onsubmit='return confirm(\'Supprimer cet utilisateur ?\');'>";
                                        echo "<input type='hidden' name='delete_user_id' value='" . $row['id'] . "'>";
                                        echo "<button type='submit' class='btn btn-sm btn-danger'>Supprimer</button>";
                                        echo "</form>";
                                    } else {
                                        echo "<button type='button' class='btn btn-sm btn-secondary' disabled>Vous</button>";
                                    }
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ajouter un utilisateur</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addUserForm">
                        <div class="mb-3">
                            <label for="userName" class="form-label">Nom d'utilisateur</label>
                            <input type="text" class="form-control" id="userName" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="userEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="userEmail" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="userPassword" class="form-label">Mot de passe</label>
                            <input type="password" class="form-control" id="userPassword" name="password" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-primary">Ajouter</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
