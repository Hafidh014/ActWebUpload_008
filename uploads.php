<?php
$target_dir = "uploads/";

if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$message = "";

if (isset($_POST["submit"])) {
    $fileName = basename($_FILES["fileToUpload"]["name"]);
    $target_file = $target_dir . $fileName;
    $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $uploadOk = 1;

    $allowed = array("jpg", "jpeg", "png", "gif");

    if (file_exists($target_file)) {
        $message = "File sudah ada.";
        $uploadOk = 0;
    }

    if ($_FILES["fileToUpload"]["size"] > 500000) {
        $message = "Ukuran file terlalu besar. Maksimal 500KB.";
        $uploadOk = 0;
    }

    if (!in_array($fileType, $allowed)) {
        $message = "Hanya file JPG, JPEG, PNG, dan GIF yang diperbolehkan.";
        $uploadOk = 0;
    }

    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
            $message = "File berhasil diunggah.";
        } else {
            $message = "File gagal diunggah.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Upload</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #ffe6ff;
            padding: 40px;
        }

        .container {
            background: white;
            max-width: 900px;
            margin: auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
        }

        .message {
            color: #fb4ffe;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .gallery {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            margin-top: 20px;
        }

        .card {
            width: 200px;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 15px;
            background: #fff5ff;
        }

        .card img {
            width: 100%;
            height: 140px;
            object-fit: cover;
            border-radius: 8px;
        }

        .card a {
            display: inline-block;
            margin: 5px;
            padding: 8px 12px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .download {
            background: #28a745;
        }

        .delete {
            background: #dc3545;
        }

        .back {
            display: inline-block;
            margin-top: 25px;
            background: #fb4ffe;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>Hasil Upload File</h2>

    <div class="message">
        <?php echo $message; ?>
    </div>

    <div class="gallery">
        <?php
        $files = scandir($target_dir);

        foreach ($files as $file) {
            if ($file != "." && $file != "..") {
                echo "
                <div class='card'>
                    <img src='uploads/$file'>
                    <p>$file</p>

                    <a class='download' href='uploads/$file' download>Unduh</a>
                    <a class='delete' href='delete.php?file=$file' onclick='return confirm(\"Yakin ingin menghapus file ini?\")'>Delete</a>
                </div>
                ";
            }
        }
        ?>
    </div>

    <a class="back" href="index.html">Upload Lagi</a>
</div>

</body>
</html>