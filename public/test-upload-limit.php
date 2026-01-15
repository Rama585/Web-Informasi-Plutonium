<?php
echo "<h2>🛠️ PHP Upload Configuration Check</h2>";
echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px;'>";
echo "upload_max_filesize: <strong>" . ini_get('upload_max_filesize') . "</strong><br>";
echo "post_max_size: <strong>" . ini_get('post_max_size') . "</strong><br>";
echo "max_file_uploads: <strong>" . ini_get('max_file_uploads') . "</strong><br>";
echo "memory_limit: <strong>" . ini_get('memory_limit') . "</strong><br>";
echo "</div>";

// Test form upload
echo '<hr><h2>📤 Test Upload Form</h2>';
echo '<form method="POST" enctype="multipart/form-data">';
echo '<input type="file" name="testfile"><br><br>';
echo '<button type="submit" style="background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px;">Test Upload</button>';
echo '</form>';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo '<hr><h2>📊 Upload Result:</h2>';

    if (empty($_FILES)) {
        echo "<div style='background: #fff3cd; padding: 15px; color: #856404;'>";
        echo "❌ <strong>TIDAK ADA FILE YANG DITERIMA!</strong><br>";
        echo "File tidak sampai ke server. Kemungkinan:<br>";
        echo "1. File terlalu besar<br>";
        echo "2. post_max_size terlalu kecil<br>";
        echo "3. Form tidak punya enctype='multipart/form-data'<br>";
        echo "</div>";
    } else {
        echo '<pre style="background: #e9ecef; padding: 15px;">';
        print_r($_FILES);
        echo '</pre>';

        if ($_FILES['testfile']['error']) {
            echo "<div style='background: #f8d7da; padding: 15px; color: #721c24;'>";
            echo "❌ <strong>ERROR UPLOAD!</strong><br>";
            echo "Error Code: " . $_FILES['testfile']['error'] . "<br>";

            $errors = [
                0 => '✅ No error - File berhasil',
                1 => '❌ File terlalu besar (melebihi upload_max_filesize)',
                2 => '❌ File terlalu besar (melebihi MAX_FILE_SIZE di form HTML)',
                3 => '❌ File hanya terupload sebagian',
                4 => '❌ Tidak ada file yang diupload',
                6 => '❌ Folder temporary tidak ada',
                7 => '❌ Gagal menulis ke disk',
                8 => '❌ Ekstensi PHP menghentikan upload'
            ];

            echo "Error Meaning: <strong>" . ($errors[$_FILES['testfile']['error']] ?? 'Unknown error') . "</strong>";
            echo "</div>";
        } else {
            echo "<div style='background: #d4edda; padding: 15px; color: #155724;'>";
            echo "✅ <strong>SUCCESS! File diterima server.</strong><br>";
            echo "Nama: " . $_FILES['testfile']['name'] . "<br>";
            echo "Size: " . $_FILES['testfile']['size'] . " bytes<br>";
            echo "Type: " . $_FILES['testfile']['type'] . "<br>";
            echo "</div>";
        }
    }
}
