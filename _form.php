<style>

.container {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
}

.card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    overflow: hidden;
    border: none;
}

.card-header {
    background: linear-gradient(135deg, #3498db, #2980b9);
    color: white;
    padding: 25px 30px;
    border-bottom: none;
}

.card-header h3 {
    margin: 0;
    font-weight: 500;
    font-size: 1.5rem;
    display: flex;
    align-items: center;
    gap: 10px;
}

.card-header h3 b {
    font-weight: 600;
    color: #fff;
    background: rgba(255,255,255,0.2);
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 1rem;
}

.card-body {
    padding: 30px;
}


.form-group {
    margin-bottom: 25px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #2c3e50;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Estilos para los inputs */
.form-control {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background-color: #f8f9fa;
}

.form-control:focus {
    outline: none;
    border-color: #3498db;
    background-color: #fff;
    box-shadow: 0 0 0 4px rgba(52, 152, 219, 0.1);
}

/* Estado de error */
.form-control.is-invalid {
    border-color: #e74c3c;
    background-color: #fff;
}

.form-control.is-invalid:focus {
    box-shadow: 0 0 0 4px rgba(231, 76, 60, 0.1);
}

.invalid-feedback {
    color: #e74c3c;
    font-size: 0.85rem;
    margin-top: 5px;
    padding-left: 15px;
    position: relative;
}

.invalid-feedback::before {
    content: "⚠️";
    position: absolute;
    left: -5px;
    top: 0;
    font-size: 0.85rem;
}

/* Input de archivo */
.form-control-file {
    padding: 10px;
    background-color: #f8f9fa;
    border: 2px dashed #cbd5e0;
    border-radius: 10px;
    width: 100%;
    cursor: pointer;
    transition: all 0.3s ease;
}

.form-control-file:hover {
    border-color: #3498db;
    background-color: #ebf5ff;
}

.form-control-file::-webkit-file-upload-button {
    background: #3498db;
    color: white;
    padding: 8px 15px;
    border: none;
    border-radius: 6px;
    margin-right: 10px;
    cursor: pointer;
    transition: background 0.3s ease;
}

.form-control-file::-webkit-file-upload-button:hover {
    background: #2980b9;
}

/* Botón de enviar */
.btn-success {
    background: linear-gradient(135deg, #2ecc71, #27ae60);
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 25px;
    font-weight: 500;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 4px 15px rgba(46, 204, 113, 0.3);
    border: none;
    margin-top: 10px;
}

.btn-success:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(46, 204, 113, 0.4);
}

.btn-success:active {
    transform: translateY(0);
}

/* Responsive */
@media (max-width: 768px) {
    .card-header {
        padding: 20px;
    }
    
    .card-body {
        padding: 20px;
    }
    
    .form-group label {
        font-size: 0.85rem;
    }
    
    .form-control {
        padding: 10px 12px;
    }
    
    .btn-success {
        width: 100%;
        justify-content: center;
    }
}
</style>

<div class="container">
    <div class="card">
        <div class="card-header">
            <h3>
                <i class="bi bi-person-badge"></i>
                <?php if (!empty($user['id'])): ?>
                    Actualizar Usuario <b><?php echo htmlspecialchars($user['name']) ?></b>
                <?php else: ?>
                    <i class="bi bi-person-plus"></i> Crear Nuevo Usuario
                <?php endif ?>
            </h3>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data" action="">
                <div class="form-group">
                    <label>
                        <i class="bi bi-person"></i> Nombre Completo
                    </label>
                    <input 
                        name="name" 
                        value="<?php echo htmlspecialchars($user['name'] ?? '') ?>"
                        class="form-control <?php echo !empty($errors['name']) ? 'is-invalid' : '' ?>"
                        placeholder="Ej: Juan Pérez"
                    >
                    <?php if (!empty($errors['name'])): ?>
                        <div class="invalid-feedback">
                            <?php echo htmlspecialchars($errors['name']) ?>
                        </div>
                    <?php endif ?>
                </div>

                <div class="form-group">
                    <label>
                        <i class="bi bi-at"></i> Usuario
                    </label>
                    <input 
                        name="username" 
                        value="<?php echo htmlspecialchars($user['username'] ?? '') ?>"
                        class="form-control <?php echo !empty($errors['username']) ? 'is-invalid' : '' ?>"
                        placeholder="Ej: juanperez123"
                    >
                    <?php if (!empty($errors['username'])): ?>
                        <div class="invalid-feedback">
                            <?php echo htmlspecialchars($errors['username']) ?>
                        </div>
                    <?php endif ?>
                </div>

                <div class="form-group">
                    <label>
                        <i class="bi bi-envelope"></i> Correo Electrónico
                    </label>
                    <input 
                        name="email" 
                        value="<?php echo htmlspecialchars($user['email'] ?? '') ?>"
                        class="form-control <?php echo !empty($errors['email']) ? 'is-invalid' : '' ?>"
                        placeholder="Ej: correo@ejemplo.com"
                    >
                    <?php if (!empty($errors['email'])): ?>
                        <div class="invalid-feedback">
                            <?php echo htmlspecialchars($errors['email']) ?>
                        </div>
                    <?php endif ?>
                </div>

                <div class="form-group">
                    <label>
                        <i class="bi bi-telephone"></i> Teléfono
                    </label>
                    <input 
                        name="phone" 
                        value="<?php echo htmlspecialchars($user['phone'] ?? '') ?>"
                        class="form-control <?php echo !empty($errors['phone']) ? 'is-invalid' : '' ?>"
                        placeholder="Ej: 123-456-7890"
                    >
                    <?php if (!empty($errors['phone'])): ?>
                        <div class="invalid-feedback">
                            <?php echo htmlspecialchars($errors['phone']) ?>
                        </div>
                    <?php endif ?>
                </div>

                <div class="form-group">
                    <label>
                        <i class="bi bi-globe"></i> Sitio Web
                    </label>
                    <input 
                        name="website" 
                        value="<?php echo htmlspecialchars($user['website'] ?? '') ?>"
                        class="form-control <?php echo !empty($errors['website']) ? 'is-invalid' : '' ?>"
                        placeholder="Ej: mipagina.com"
                    >
                    <?php if (!empty($errors['website'])): ?>
                        <div class="invalid-feedback">
                            <?php echo htmlspecialchars($errors['website']) ?>
                        </div>
                    <?php endif ?>
                </div>

                <div class="form-group">
                    <label>
                        <i class="bi bi-image"></i> Foto de Perfil
                    </label>
                    <input 
                        name="picture" 
                        type="file" 
                        class="form-control-file"
                        accept="image/*"
                    >
                    <small style="color: #7f8c8d; margin-top: 5px; display: block;">
                        <i class="bi bi-info-circle"></i> Formatos permitidos: JPG, PNG, GIF (Max. 2MB)
                    </small>
                </div>

                <button class="btn-success">
                    <i class="bi bi-check2-circle"></i>
                    <?php if (!empty($user['id'])): ?>
                        Actualizar Usuario
                    <?php else: ?>
                        Crear Usuario
                    <?php endif ?>
                </button>
            </form>
        </div>
    </div>
</div>