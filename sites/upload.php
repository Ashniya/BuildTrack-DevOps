<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date     = htmlspecialchars($_POST['date']);
    $progress = nl2br(htmlspecialchars($_POST['progress']));
    $time     = date("h:i A");

    // Build entry HTML
    $entry  = "<div class='mb-4 border p-3 rounded'>";
    $entry .= "<p><strong>Date:</strong> {$date} | <strong>Time:</strong> {$time}</p>";
    $entry .= "<p>{$progress}</p>";

    // Ensure uploads dir exists
    $uploadDir = __DIR__ . '/uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Process multiple images
    foreach ($_FILES['images']['tmp_name'] as $i => $tmpName) {
        if ($_FILES['images']['error'][$i] === UPLOAD_ERR_OK) {
            $origName  = basename($_FILES['images']['name'][$i]);
            $newName   = time() . "_{$i}_" . $origName;
            $target    = $uploadDir . $newName;
            if (move_uploaded_file($tmpName, $target)) {
                // Use **relative** path for <img> src in site1.php
                $entry .= "<img src='uploads/{$newName}' class='mt-2 mb-2 max-w-xs'><br>";
            }
        }
    }

    $entry .= "</div>\n<hr>\n";

    // Append to updates.txt
    $txtFile = __DIR__ . '/updates.txt';
    $success = file_put_contents($txtFile, $entry, FILE_APPEND | LOCK_EX);

    // Redirect back with flag
    $flag = $success ? 1 : 0;
    header("Location: site1.php?success={$flag}");
    exit;
}
?>
