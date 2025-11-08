<?php include_once "includes/header.php";
require_once "../conexion.php";
$id = $_GET['id'];
$sqlpermisos = mysqli_query($conexion, "SELECT * FROM permisos ORDER BY nombre ASC");
$usuarios = mysqli_query($conexion, "SELECT * FROM usuario WHERE idusuario = $id");
$consulta = mysqli_query($conexion, "SELECT * FROM detalle_permisos WHERE id_usuario = $id");
$resultUsuario = mysqli_num_rows($usuarios);
if (empty($resultUsuario)) {
    header("Location: usuarios.php");
    exit();
}
$datos = array();
foreach ($consulta as $asignado) {
    $datos[$asignado['id_permiso']] = true;
}
if (isset($_POST['permisos'])) {
    $id_user = $_GET['id'];
    $permisos = $_POST['permisos'];
    mysqli_query($conexion, "DELETE FROM detalle_permisos WHERE id_usuario = $id_user");
    if (!empty($permisos)) {
        foreach ($permisos as $permiso) {
            $permiso = mysqli_real_escape_string($conexion, $permiso);
            $sql = mysqli_query($conexion, "INSERT INTO detalle_permisos(id_usuario, id_permiso) VALUES ('$id_user','$permiso')");
        }
        header("Location:rol.php?id=".$id_user."&m=si");
        exit();
    } else {
        header("Location:rol.php?id=".$id_user."&m=si");
        exit();
    }
}
$usuario_data = mysqli_fetch_assoc($usuarios);
?>

<style>
.roles-container {
    background: #f8f9fa;
    min-height: calc(100vh - 100px);
    padding: 20px;
}

.roles-card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    padding: 12px;
    margin-bottom: 12px;
    border: 1px solid #e0e0e0;
}

.roles-header {
    background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
    color: white;
    padding: 8px 12px;
    border-radius: 8px 8px 0 0;
    margin: -12px -12px 12px -12px;
}

.roles-header h4 {
    margin: 0;
    font-weight: 600;
    font-size: 0.95rem;
}

.permisos-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 15px;
    margin: 20px 0;
}

.permiso-item {
    background: #f8f9fa;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    padding: 15px;
    transition: all 0.3s;
    cursor: pointer;
}

.permiso-item:hover {
    border-color: #2193b0;
    background: #e8f4f8;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(33, 147, 176, 0.2);
}

.permiso-item input[type="checkbox"] {
    width: 20px;
    height: 20px;
    cursor: pointer;
    margin-right: 10px;
}

.permiso-item input[type="checkbox"]:checked + label {
    color: #2193b0;
    font-weight: 600;
}

.permiso-item label {
    cursor: pointer;
    margin: 0;
    font-size: 0.95rem;
    color: #495057;
    display: flex;
    align-items: center;
    width: 100%;
}

.permiso-icon {
    margin-right: 8px;
    font-size: 1.1rem;
    color: #2193b0;
}

.btn-guardar {
    background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
    color: white;
    border: none;
    padding: 12px 40px;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    width: 100%;
    margin-top: 20px;
}

.btn-guardar:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(33, 147, 176, 0.4);
}

.alert-success {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    border: none;
}

.user-info {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    text-align: center;
}

.user-info h5 {
    margin: 0;
    font-weight: 600;
}

.user-info p {
    margin: 5px 0 0 0;
    opacity: 0.9;
    font-size: 0.9rem;
}

@media (max-width: 768px) {
    .permisos-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="roles-container">
    <div class="roles-card">
        <div class="roles-header">
            <h4><i class="fas fa-user-shield"></i> Gestión de Permisos y Roles</h4>
        </div>
        
        <?php if(isset($_GET['m']) && $_GET['m'] == 'si') { ?>
            <div class="alert-success">
                <i class="fas fa-check-circle"></i> Permisos actualizados correctamente
            </div>
        <?php } ?>
        
        <div class="user-info">
            <h5><i class="fas fa-user"></i> <?php echo htmlspecialchars($usuario_data['nombre']); ?></h5>
            <p>Usuario: <?php echo htmlspecialchars($usuario_data['usuario']); ?></p>
        </div>
        
        <form method="post" action="">
            <div class="permisos-grid">
                <?php 
                $permisos_iconos = array(
                    'configuracion' => 'fas fa-cogs',
                    'clientes' => 'fas fa-users',
                    'productos' => 'fas fa-tshirt',
                    'nueva_venta' => 'fas fa-cash-register',
                    'ventas' => 'fas fa-shopping-cart',
                    'usuarios' => 'fas fa-user-tie',
                    'estadisticas' => 'fas fa-chart-line',
                    'reporte' => 'fas fa-file-alt',
                    'calendario' => 'fas fa-calendar',
                    'idcristal' => 'fas fa-glasses',
                    'categorias' => 'fas fa-tags',
                    'prueba' => 'fas fa-flask'
                );
                
                $permisos_nombres = array(
                    'configuracion' => 'Configuración',
                    'clientes' => 'Clientes',
                    'productos' => 'Productos',
                    'nueva_venta' => 'Punto de Venta',
                    'ventas' => 'Lista de Ventas',
                    'usuarios' => 'Usuarios',
                    'estadisticas' => 'Estadísticas',
                    'reporte' => 'Reportes',
                    'calendario' => 'Calendario',
                    'idcristal' => 'ID Cristal',
                    'categorias' => 'Categorías',
                    'prueba' => 'Pruebas'
                );
                
                if (mysqli_num_rows($sqlpermisos) > 0) {
                    mysqli_data_seek($sqlpermisos, 0); // Resetear el puntero
                    while ($row = mysqli_fetch_assoc($sqlpermisos)) {
                        $nombre_permiso = strtolower($row['nombre']);
                        $icono = isset($permisos_iconos[$nombre_permiso]) ? $permisos_iconos[$nombre_permiso] : 'fas fa-key';
                        $nombre_display = isset($permisos_nombres[$nombre_permiso]) ? $permisos_nombres[$nombre_permiso] : ucfirst($row['nombre']);
                        $checked = isset($datos[$row['id']]) ? 'checked' : '';
                ?>
                    <div class="permiso-item">
                        <input type="checkbox" 
                               id="permiso_<?php echo $row['id']; ?>" 
                               name="permisos[]" 
                               value="<?php echo $row['id']; ?>"
                               <?php echo $checked; ?>>
                        <label for="permiso_<?php echo $row['id']; ?>">
                            <i class="<?php echo $icono; ?> permiso-icon"></i>
                            <?php echo htmlspecialchars($nombre_display); ?>
                        </label>
                    </div>
                <?php 
                    }
                } else {
                    echo '<div class="alert alert-warning">No hay permisos disponibles en el sistema. Por favor, verifica la base de datos.</div>';
                }
                ?>
            </div>
            
            <button class="btn-guardar" type="submit">
                <i class="fas fa-save"></i> Guardar Permisos
            </button>
        </form>
    </div>
</div>

<?php include_once "includes/footer.php"; ?>
