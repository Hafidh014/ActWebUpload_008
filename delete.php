<?php
$target_dir = "uploads/";

if (isset($_GET["file"])) {
    $file = basename($_GET["file"]);
    $path = $target_dir . $file;

    if (file_exists($path)) {
        unlink($path);
        echo "<script>
                alert('File berhasil dihapus.');
                window.location.href='uploads.php';
            </script>";
    } else {
        echo "<script>
                alert('File tidak ditemukan.');
                window.location.href='uploads.php';
            </script>";
    }
} else {
    header("Location: uploads.php");
}
?>