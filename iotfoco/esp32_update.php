<?php
// Configuración de la base de datos
define('DB_SERVER', 'mysql.webcindario.com');
define('DB_USERNAME', 'iotpascual');
define('DB_PASSWORD', 'aWE8LvilL'); // Nota: en minúsculas como en tu original
define('DB_NAME', 'iotpascual');

// Establecer conexión
$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Verificar conexión
if(!$conn) {
    die("ERROR: No se pudo conectar. " . mysqli_connect_error());
}

// Función para limpiar entrada
function clean_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// Manejar solicitud de estado
if(isset($_POST['check_LED_status'])) {
    $led_id = (int)clean_input($_POST['check_LED_status']);
    
    if($led_id >= 1 && $led_id <= 4) {
        $sql = "SELECT status FROM LED_status WHERE id = ?";
        
        if($stmt = mysqli_prepare($conn, $sql)) {
            mysqli_stmt_bind_param($stmt, "i", $led_id);
            
            if(mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                
                if(mysqli_stmt_num_rows($stmt) == 1) {
                    mysqli_stmt_bind_result($stmt, $status);
                    mysqli_stmt_fetch($stmt);
                    
                    echo $status ? "LED_is_on" : "LED_is_off";
                } else {
                    echo "LED_not_found";
                }
            }
            mysqli_stmt_close($stmt);
        }
    }
    exit;
}

// Manejar solicitud de cambio de estado
if(isset($_POST['toggle_LED'])) {
    $led_id = (int)clean_input($_POST['toggle_LED']);
    
    if($led_id >= 1 && $led_id <= 4) {
        // Obtener estado actual
        $sql = "SELECT status FROM LED_status WHERE id = ? FOR UPDATE";
        
        if($stmt = mysqli_prepare($conn, $sql)) {
            mysqli_stmt_bind_param($stmt, "i", $led_id);
            
            if(mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                
                if(mysqli_stmt_num_rows($stmt) == 1) {
                    mysqli_stmt_bind_result($stmt, $current_status);
                    mysqli_stmt_fetch($stmt);
                    $new_status = $current_status ? 0 : 1;
                    
                    // Actualizar estado
                    $update_sql = "UPDATE LED_status SET status = ? WHERE id = ?";
                    
                    if($update_stmt = mysqli_prepare($conn, $update_sql)) {
                        mysqli_stmt_bind_param($update_stmt, "ii", $new_status, $led_id);
                        
                        if(mysqli_stmt_execute($update_stmt)) {
                            echo $new_status ? "LED_is_on" : "LED_is_off";
                        } else {
                            echo "UPDATE_FAILED";
                        }
                        mysqli_stmt_close($update_stmt);
                    }
                }
            }
            mysqli_stmt_close($stmt);
        }
    }
    exit;
}

// Cerrar conexión
mysqli_close($conn);
?>