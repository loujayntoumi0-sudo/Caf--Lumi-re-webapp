<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Menu.php';

$menu = new Menu($conn);
$items = $menu->getAll(false);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer le Menu - Admin Café Lumière</title>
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
        .menu-item {
            background: white;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .menu-item-info h5 {
            margin: 0;
            color: #2c3e50;
        }
        .menu-item-info p {
            margin: 5px 0 0 0;
            color: #666;
            font-size: 14px;
        }
        .menu-item-price {
            font-weight: bold;
            color: #f39c12;
            font-size: 18px;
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
                <a href="menu.php" class="active">Gérer le Menu</a>
                <a href="users.php">Utilisateurs</a>
                <a href="../../accueil.html">Retour au site</a>
                <a href="logout.php">Déconnexion</a>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 content-area">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h2>Gérer le Menu</h2>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addItemModal">+ Ajouter un article</button>
                </div>

                <div>
                    <?php foreach ($items as $item): ?>
                    <div class="menu-item">
                        <div class="menu-item-info">
                            <h5><?php echo htmlspecialchars($item['name']); ?> <span style="font-size: 12px; color: #999;">(<?php echo htmlspecialchars($item['category']); ?>)</span></h5>
                            <p><?php echo htmlspecialchars($item['description']); ?></p>
                        </div>
                        <div>
                            <div class="menu-item-price"><?php echo number_format($item['price'], 2); ?> €</div>
                            <small style="color: <?php echo $item['available'] ? 'green' : 'red'; ?>;">
                                <?php echo $item['available'] ? 'Disponible' : 'Non disponible'; ?>
                            </small>
                        </div>
                        <div>
                            <button class="btn btn-sm btn-warning" onclick='editItem(<?php echo json_encode($item, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'>Éditer</button>
                            <button class="btn btn-sm btn-danger" onclick="deleteItem(<?php echo $item['id']; ?>)">Supprimer</button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Item Modal -->
    <div class="modal fade" id="addItemModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ajouter un article</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addItemForm">
                        <div class="mb-3">
                            <label for="itemName" class="form-label">Nom</label>
                            <input type="text" class="form-control" id="itemName" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="itemDescription" class="form-label">Description</label>
                            <textarea class="form-control" id="itemDescription" name="description" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="itemPrice" class="form-label">Prix</label>
                            <input type="number" class="form-control" id="itemPrice" name="price" step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label for="itemCategory" class="form-label">Catégorie</label>
                            <select class="form-control" id="itemCategory" name="category" required>
                                <option value="Boissons">Boissons</option>
                                <option value="Pâtisseries">Pâtisseries</option>
                                <option value="Sandwichs">Sandwichs</option>
                                <option value="Snacks">Snacks</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="itemImageUrl" class="form-label">URL de l'image</label>
                            <input type="url" class="form-control" id="itemImageUrl" name="image_url">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-primary" onclick="submitAddItem()">Ajouter</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Item Modal -->
    <div class="modal fade" id="editItemModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modifier un article</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editItemForm">
                        <input type="hidden" id="editItemId" name="id">
                        <div class="mb-3">
                            <label for="editItemName" class="form-label">Nom</label>
                            <input type="text" class="form-control" id="editItemName" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="editItemDescription" class="form-label">Description</label>
                            <textarea class="form-control" id="editItemDescription" name="description" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="editItemPrice" class="form-label">Prix</label>
                            <input type="number" class="form-control" id="editItemPrice" name="price" step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label for="editItemCategory" class="form-label">Catégorie</label>
                            <select class="form-control" id="editItemCategory" name="category" required>
                                <option value="Boissons">Boissons</option>
                                <option value="Pâtisseries">Pâtisseries</option>
                                <option value="Sandwichs">Sandwichs</option>
                                <option value="Snacks">Snacks</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="editItemImageUrl" class="form-label">URL de l'image</label>
                            <input type="url" class="form-control" id="editItemImageUrl" name="image_url">
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="editItemAvailable" name="available">
                            <label class="form-check-label" for="editItemAvailable">Disponible</label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-primary" onclick="submitEditItem()">Enregistrer</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function submitAddItem() {
            const form = document.getElementById('addItemForm');
            const formData = new FormData(form);
            const data = Object.fromEntries(formData);

            fetch('../api/menu.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    location.reload();
                } else {
                    alert('Erreur: ' + result.message);
                }
            })
            .catch(error => alert('Erreur: ' + error));
        }

        function editItem(item) {
            document.getElementById('editItemId').value = item.id;
            document.getElementById('editItemName').value = item.name;
            document.getElementById('editItemDescription').value = item.description;
            document.getElementById('editItemPrice').value = item.price;
            document.getElementById('editItemCategory').value = item.category;
            document.getElementById('editItemImageUrl').value = item.image_url || '';
            document.getElementById('editItemAvailable').checked = item.available == 1 || item.available === true;

            const editModal = new bootstrap.Modal(document.getElementById('editItemModal'));
            editModal.show();
        }

        function submitEditItem() {
            const form = document.getElementById('editItemForm');
            const formData = new FormData(form);
            const data = Object.fromEntries(formData);
            data.available = document.getElementById('editItemAvailable').checked ? 1 : 0;
            data.price = parseFloat(data.price);
            data.id = parseInt(data.id, 10);

            fetch('../api/menu.php', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    location.reload();
                } else {
                    alert('Erreur: ' + result.message);
                }
            })
            .catch(error => alert('Erreur: ' + error));
        }

        function deleteItem(id) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cet article?')) {
                fetch('../api/menu.php?id=' + id, {
                    method: 'DELETE'
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        location.reload();
                    } else {
                        alert('Erreur: ' + result.message);
                    }
                })
                .catch(error => alert('Erreur: ' + error));
            }
        }
    </script>
</body>
</html>
