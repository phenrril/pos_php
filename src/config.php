<?php include_once "includes/header.php";
require_once "../conexion.php";
$id_user = $_SESSION['idUser'];
$permiso = "configuracion";
$sql = mysqli_query($conexion, "SELECT p.*, d.* FROM permisos p INNER JOIN detalle_permisos d ON p.id = d.id_permiso WHERE d.id_usuario = $id_user AND p.nombre = '$permiso'");
$existe = mysqli_fetch_all($sql);
if (empty($existe) && $id_user != 1){   
    header("location:permisos.php");
    exit();
}
$query = mysqli_query($conexion, "SELECT * FROM configuracion");
$data = mysqli_fetch_assoc($query);

if ($_POST) {
    $alert = '';
    if (empty($_POST['nombre']) || empty($_POST['telefono']) || empty($_POST['email']) || empty($_POST['direccion'])) {
        $alert = '<div class="alert alert-danger" role="alert">
            <i class="fas fa-exclamation-circle"></i> Todos los campos son obligatorios
        </div>';
    } else {
        $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
        $telefono = mysqli_real_escape_string($conexion, $_POST['telefono']);
        $email = mysqli_real_escape_string($conexion, $_POST['email']);
        $direccion = mysqli_real_escape_string($conexion, $_POST['direccion']);
        $id = intval($_POST['id']);
        
        $update = mysqli_query($conexion, "UPDATE configuracion SET nombre = '$nombre', telefono = '$telefono', email = '$email', direccion = '$direccion' WHERE id = $id");
        if ($update) {
            $alert = '<div class="alert alert-success" role="alert">
                <i class="fas fa-check-circle"></i> Datos modificados correctamente
            </div>';
            // Refrescar los datos
            $query = mysqli_query($conexion, "SELECT * FROM configuracion WHERE id = $id");
            $data = mysqli_fetch_assoc($query);
        } else {
            $alert = '<div class="alert alert-danger" role="alert">
                <i class="fas fa-times-circle"></i> Error al modificar: ' . mysqli_error($conexion) . '
            </div>';
        }
    }
}
?>

<style>
.config-container {
    background: #f8f9fa;
    min-height: calc(100vh - 100px);
    padding: 20px;
}

.config-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    padding: 0;
    margin-bottom: 20px;
    border: 1px solid #e0e0e0;
    overflow: hidden;
}

.config-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px 30px;
    border-radius: 12px 12px 0 0;
}

.config-header h4 {
    margin: 0;
    font-weight: 600;
    font-size: 1.5rem;
    display: flex;
    align-items: center;
    gap: 10px;
}

.config-body {
    padding: 30px;
}

.form-group-modern {
    margin-bottom: 25px;
}

.form-label-modern {
    font-weight: 600;
    color: #495057;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.95rem;
}

.form-label-modern i {
    color: #667eea;
    font-size: 1rem;
}

.form-control-modern {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s;
    background: #fafafa;
}

.form-control-modern:focus {
    outline: none;
    border-color: #667eea;
    background: white;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.form-control-modern::placeholder {
    color: #adb5bd;
}

.btn-config-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 12px 35px;
    border-radius: 8px;
    font-weight: 600;
    border: none;
    transition: all 0.3s;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 1rem;
}

.btn-config-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    color: white;
    text-decoration: none;
}

.btn-config-secondary {
    background: #6c757d;
    color: white;
    padding: 12px 35px;
    border-radius: 8px;
    font-weight: 600;
    border: none;
    transition: all 0.3s;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-config-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(108, 117, 125, 0.4);
    color: white;
    text-decoration: none;
}

.info-box {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 15px;
}

.info-box i {
    font-size: 2rem;
    opacity: 0.9;
}

.info-box-content h5 {
    margin: 0 0 5px 0;
    font-weight: 600;
    font-size: 1.1rem;
}

.info-box-content p {
    margin: 0;
    opacity: 0.95;
    font-size: 0.9rem;
}

.alert {
    border-radius: 8px;
    padding: 15px 20px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.alert i {
    font-size: 1.2rem;
}

.form-row-modern {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

@media (max-width: 768px) {
    .form-row-modern {
        grid-template-columns: 1fr;
    }
    
    .config-body {
        padding: 20px;
    }
    
    .config-header {
        padding: 15px 20px;
    }
}
</style>

<div class="config-container">
    <div class="config-card">
        <div class="config-header">
            <h4>
                <i class="fas fa-cogs"></i>
                Configuración de la Empresa
            </h4>
        </div>
        <div class="config-body">
            <!-- Información -->
            <div class="info-box">
                <i class="fas fa-info-circle"></i>
                <div class="info-box-content">
                    <h5>Información de la Empresa</h5>
                    <p>Actualiza los datos de tu empresa que aparecerán en los tickets y documentos del sistema.</p>
                </div>
            </div>

            <!-- Alertas -->
            <?php echo isset($alert) ? $alert : ''; ?>

            <!-- Formulario -->
            <form action="" method="post" autocomplete="off">
                <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                
                <div class="form-group-modern">
                    <label for="nombre" class="form-label-modern">
                        <i class="fas fa-building"></i>
                        Nombre de la Empresa <span class="text-danger">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="nombre" 
                        id="nombre" 
                        class="form-control-modern" 
                        value="<?php echo htmlspecialchars($data['nombre'], ENT_QUOTES, 'UTF-8'); ?>" 
                        placeholder="Ingrese el nombre de la empresa" 
                        required
                    >
                </div>

                <div class="form-row-modern">
                    <div class="form-group-modern">
                        <label for="telefono" class="form-label-modern">
                            <i class="fas fa-phone"></i>
                            Teléfono <span class="text-danger">*</span>
                        </label>
                        <input 
                            type="tel" 
                            name="telefono" 
                            id="telefono" 
                            class="form-control-modern" 
                            value="<?php echo htmlspecialchars($data['telefono'], ENT_QUOTES, 'UTF-8'); ?>" 
                            placeholder="Ej: +54 11 1234-5678" 
                            required
                        >
                    </div>

                    <div class="form-group-modern">
                        <label for="email" class="form-label-modern">
                            <i class="fas fa-envelope"></i>
                            Correo Electrónico <span class="text-danger">*</span>
                        </label>
                        <input 
                            type="email" 
                            name="email" 
                            id="email" 
                            class="form-control-modern" 
                            value="<?php echo htmlspecialchars($data['email'], ENT_QUOTES, 'UTF-8'); ?>" 
                            placeholder="contacto@empresa.com" 
                            required
                        >
                    </div>
                </div>

                <div class="form-group-modern">
                    <label for="direccion" class="form-label-modern">
                        <i class="fas fa-map-marker-alt"></i>
                        Dirección <span class="text-danger">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="direccion" 
                        id="direccion" 
                        class="form-control-modern" 
                        value="<?php echo htmlspecialchars($data['direccion'], ENT_QUOTES, 'UTF-8'); ?>" 
                        placeholder="Ingrese la dirección completa de la empresa" 
                        required
                    >
                </div>

                <div class="text-right mt-4">
                    <button type="submit" class="btn-config-primary">
                        <i class="fas fa-save"></i>
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include_once "includes/footer.php"; ?>