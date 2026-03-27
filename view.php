<?php
require 'users/users.php';

if (!isset($_GET['id'])) {
    include 'partials/not_found.php';
    exit;
}

$userId = $_GET['id'];
$user = getUserById($userId);

if (!$user) {
    include 'partials/not_found.php';
    exit;
}

include 'partials/header.php';
?>

<style>

.container {
    padding: 20px;
    max-width: 800px;
    margin: 0 auto;
}

.card {
    background-color: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    border: none;
}

.card-header {
    background-color: #3498db;
    color: white;
    padding: 15px 20px;
    border-bottom: none;
    display: flex;
    align-items: center;
    gap: 15px;
}

.card-header h2 {
    margin: 0;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 1.2rem;
    display: flex;
    align-items: center;
    gap: 10px;
    flex: 1;
}

.card-header h2 i {
    font-size: 1.3rem;
}

.card-body {
    padding: 30px;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 25px;
    margin-bottom: 30px;
}

.info-item {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    transition: transform 0.2s ease-in-out;
    border: 1px solid #e0e0e0;
}

.info-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    border-color: #3498db;
}

.info-label {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #7f8c8d;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 10px;
}

.info-label i {
    color: #3498db;
    font-size: 1rem;
}

.info-value {
    font-size: 1.1rem;
    color: #2c3e50;
    font-weight: 500;
    word-break: break-word;
}

.info-value a {
    color: #3498db;
    text-decoration: none;
}

.info-value a:hover {
    text-decoration: underline;
}


.action-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 2px solid #e0e0e0;
    flex-wrap: wrap;
}

.btn {
    padding: 10px 25px;
    border: none;
    border-radius: 25px;
    font-size: 0.95rem;
    font-weight: 500;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.2s ease-in-out;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}


.btn-edit {
    background: linear-gradient(135deg, #2ecc71, #27ae60);
    color: white;
    box-shadow: 0 4px 15px rgba(46, 204, 113, 0.3);
}

.btn-edit:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(46, 204, 113, 0.4);
}


.btn-delete {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    color: white;
    box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
}

.btn-delete:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(231, 76, 60, 0.4);
}


.btn-back {
    background: linear-gradient(135deg, #95a5a6, #7f8c8d);
    color: white;
    box-shadow: 0 4px 15px rgba(149, 165, 166, 0.3);
}

.btn-back:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(149, 165, 166, 0.4);
}

/* Responsive */
@media (max-width: 768px) {
    .info-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .card-header {
        padding: 12px 15px;
    }
    
    .card-body {
        padding: 20px;
    }
    
    .profile-image img,
    .profile-image .no-image {
        width: 120px;
        height: 120px;
    }
    
    .action-buttons {
        flex-direction: column;
        align-items: stretch;
    }
    
    .btn {
        justify-content: center;
    }
}


form {
    display: inline-block;
    margin: 0;
}

button.btn {
    border: none;
    font-family: inherit;
}



.profile-image {
    text-align: center;
    margin-bottom: 30px;
    padding: 20px;
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border-radius: 15px;
}

.profile-image img {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid white;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.profile-image .no-image {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    margin: 0 auto;
    border: 4px solid white;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    font-size: 3rem;
    transition: transform 0.2s ease;
}

.profile-image .no-image:hover {
    transform: scale(1.05);
}


</style>

<div class="container">
    <div class="card">
        <div class="card-header">
            <h2>
                <i class="bi bi-person-circle"></i>
                Ver Usuario
            </h2>
            <span style="background: rgba(255,255,255,0.2); padding: 5px 15px; border-radius: 25px; font-size: 0.9rem;">
                <i class="bi bi-hash"></i> ID: <?php echo $user['id'] ?>
            </span>
        </div>
        
        <div class="card-body">
            <!-- Imagen de perfil -->
            <div class="card-body">
    <!-- Imagen de perfil -->
    <div class="profile-image">
        <?php 
        
        $colores = ['#3498db', '#2ecc71', '#e74c3c', '#f39c12', '#9b59b6', '#1abc9c', '#e67e22', '#34495e'];
        
        if (isset($user['extension']) && !empty($user['extension'])): 
        ?>
            <img src="<?php echo "users/images/" . $user['id'] . "." . $user['extension']; ?>" 
                 alt="Avatar de <?php echo htmlspecialchars($user['name']) ?>"
                 title="<?php echo htmlspecialchars($user['name']) ?>">
        <?php else: 
           
            $color = $colores[crc32($user['name']) % count($colores)];
           
            $inicial = strtoupper(substr($user['name'], 0, 1));
        ?>
            <div class="no-image" style="background: <?php echo $color ?>; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 3rem;">
                <?php echo $inicial; ?>
            </div>
        <?php endif; ?>
   
    

            <!-- Grid de información -->
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">
                        <i class="bi bi-person"></i>
                        Nombre Completo
                    </div>
                    <div class="info-value">
                        <?php echo htmlspecialchars($user['name']) ?>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">
                        <i class="bi bi-at"></i>
                        Usuario
                    </div>
                    <div class="info-value">
                        <?php echo htmlspecialchars($user['username']) ?>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">
                        <i class="bi bi-envelope"></i>
                        Email
                    </div>
                    <div class="info-value">
                        <a href="mailto:<?php echo htmlspecialchars($user['email']) ?>">
                            <?php echo htmlspecialchars($user['email']) ?>
                        </a>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">
                        <i class="bi bi-telephone"></i>
                        Teléfono
                    </div>
                    <div class="info-value">
                        <a href="tel:<?php echo htmlspecialchars($user['phone']) ?>">
                            <?php echo htmlspecialchars($user['phone']) ?>
                        </a>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">
                        <i class="bi bi-globe"></i>
                        Sitio Web
                    </div>
                    <div class="info-value">
                        <a href="http://<?php echo htmlspecialchars($user['website']) ?>" target="_blank">
                            <?php echo htmlspecialchars($user['website']) ?>
                            <i class="bi bi-box-arrow-up-right" style="font-size: 0.8rem; margin-left: 5px;"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Botones de acción -->
            <div class="action-buttons">
                <a href="index.php" class="btn btn-back">
                    <i class="bi bi-arrow-left"></i>
                    Volver
                </a>
                
                <a href="update.php?id=<?php echo $user['id'] ?>" class="btn btn-edit">
                    <i class="bi bi-pencil"></i>
                    Actualizar
                </a>
                
                <form method="POST" action="delete.php" onsubmit="return confirm('¿Estás seguro de eliminar este usuario?')">
                    <input type="hidden" name="id" value="<?php echo $user['id'] ?>">
                    <button type="submit" class="btn btn-delete">
                        <i class="bi bi-trash"></i>
                        Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'partials/footer.php' ?>
