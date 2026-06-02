<?php
$targetDir = "img/"; 
$videoFile = "data/grid-video.txt";

// Función para reemplazar imágenes
function saveImage($inputName, $fileNameBase) {
    global $targetDir;

    if (!isset($_FILES[$inputName]) || $_FILES[$inputName]['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $targetFile = $targetDir . $fileNameBase . ".jpg";

    // Eliminar archivo previo si existe
    if (file_exists($targetFile)) {
        unlink($targetFile);
    }

    if (move_uploaded_file($_FILES[$inputName]['tmp_name'], $targetFile)) {
        return true;
    }

    return false;
}

$updated = false;

// Guardar imágenes
if (saveImage("vertical", "vertical")) $updated = true;
if (saveImage("horizontal1", "horizontal1")) $updated = true;
if (saveImage("horizontal2", "horizontal2")) $updated = true;

// Guardar URL de video
if (!empty($_POST['video_url'])) {
    $url = trim($_POST['video_url']);

    // Convertir enlaces de YouTube a formato embebido
    if (strpos($url, "youtube.com/watch?v=") !== false) {
        $url = str_replace("watch?v=", "embed/", $url);
    } elseif (strpos($url, "youtu.be/") !== false) {
        $url = str_replace("youtu.be/", "youtube.com/embed/", $url);
    }

    file_put_contents($videoFile, $url);
    $updated = true;
} elseif (isset($_POST['video_url']) && $_POST['video_url'] === "") {
    // Si se dejó vacío, eliminar el archivo para volver a imagen
    if (file_exists($videoFile)) {
        unlink($videoFile);
        $updated = true;
    }
}

if ($updated) {
    header("Location: panel.php?success=1");
    exit;
} else {
    echo "No se actualizó ningún archivo.";
}
?>
