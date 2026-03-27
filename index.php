<?php
require 'users/users.php';
$users = getUsers();
include 'partials/header.php';
?>

<style>

.action-buttons {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    justify-content: center;
}

.btn-icon {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.2s ease-in-out;
    border: none;
    cursor: pointer;
    font-size: 1.1rem;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.btn-view {
    background-color: #e3f2fd;
    color: #1976d2;
}
.btn-view:hover {
    background-color: #1976d2;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(25, 118, 210, 0.3);
}

.btn-update {
    background-color: #e8f5e9;
    color: #2e7d32;
}
.btn-update:hover {
    background-color: #2e7d32;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(46, 125, 50, 0.3);
}

.btn-delete {
    background-color: #ffebee;
    color: #c62828;
}
.btn-delete:hover {
    background-color: #c62828;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(198, 40, 40, 0.3);
}

.btn-icon {
    position: relative;
}
.btn-icon:hover::after {
    content: attr(data-tooltip);
    position: absolute;
    bottom: -30px;
    left: 50%;
    transform: translateX(-50%);
    background-color: #333;
    color: white;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 0.75rem;
    white-space: nowrap;
    z-index: 1000;
}

.btn-success {
    border-radius: 25px !important;
    padding: 10px 20px !important;
    font-weight: 500 !important;
    box-shadow: 0 2px 4px rgba(40, 167, 69, 0.2) !important;
    border: none !important;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.btn-success:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(40, 167, 69, 0.3) !important;
}

.table {
    background-color: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    width: 100%;
    border-collapse: collapse;
}

.table thead th {
    background-color: #3498db;
    color: white;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 0.85rem;
    padding: 15px 10px;
    text-align: center;
}

.table td {
    text-align: center;
    vertical-align: middle;
    padding: 12px 10px;
    border-bottom: 1px solid #ecf0f1;
}

.table tbody tr:hover {
    background-color: #f8f9fa;
}

.container {
    padding: 20px;
    max-width: 1400px;
    margin: 0 auto;
}

.container p {
    margin-bottom: 25px;
}
</style>

<div class="container">
    <p>
        <a class="btn btn-success" href="create.php">
            <i class="bi bi-person-plus"></i> Crear Nuevo Usuario
        </a>
    </p>

    <table class="table">
        <thead>
        <tr>
            <th>Imagen</th>
            <th>Nombre</th>
            <th>Usuario</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Sitio web</th>
            <th>Acciones</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
              
                <td style="text-align: center; vertical-align: middle;">
                    <?php 
                    $colores = ['#3498db', '#2ecc71', '#e74c3c', '#f39c12', '#9b59b6', '#1abc9c', '#e67e22', '#34495e'];
                    
                    if (isset($user['extension']) && !empty($user['extension'])): 
                    ?>
                        <img src="users/images/<?php echo $user['id'] . '.' . $user['extension']; ?>" 
                             alt="<?php echo htmlspecialchars($user['name']); ?>"
                             style="width: 45px; height: 45px; border-radius: 50%; object-fit: cover; border: 2px solid #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <?php else: 
                        $color = $colores[crc32($user['name']) % count($colores)];
                    ?>
                        <div style="width: 45px; height: 45px; border-radius: 50%; background: <?php echo $color; ?>; display: inline-flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 1.2rem; border: 2px solid #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.1);"
                             title="<?php echo htmlspecialchars($user['name']); ?>">
                            <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                        </div>
                    <?php endif; ?>
                </td>
                
              
                <td><?php echo htmlspecialchars($user['name']); ?></td>
                
               
                <td><?php echo htmlspecialchars($user['username']); ?></td>
                
                
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                
                
                <td><?php echo htmlspecialchars($user['phone']); ?></td>
                
               
                <td>
                    <a target="_blank" href="http://<?php echo htmlspecialchars($user['website']); ?>">
                        <?php echo htmlspecialchars($user['website']); ?>
                    </a>
                </td>
                
              
                <td>
                    <div class="action-buttons">
                        <a href="view.php?id=<?php echo $user['id'] ?>" class="btn-icon btn-view" data-tooltip="Ver detalles">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="update.php?id=<?php echo $user['id'] ?>" class="btn-icon btn-update" data-tooltip="Editar usuario">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="delete.php" style="display: inline-block; margin: 0;">
                            <input type="hidden" name="id" value="<?php echo $user['id'] ?>">
                            <button type="submit" class="btn-icon btn-delete" data-tooltip="Eliminar usuario" onclick="return confirm('¿Estás seguro?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'partials/footer.php' ?>