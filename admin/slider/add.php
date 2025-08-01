<?php
include "../../includes/admin-header.php";
require_once "../../config/db.php"; // Database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $subtitle = $_POST['subtitle'];
    $button_text = $_POST['button_text'];
    $button_link = $_POST['button_link'];

if (!empty($_FILES['slide_image']['name'])) {
    $image_name = time() . "_" . basename($_FILES['slide_image']['name']);
    $target = "../../assets/uploads/slider/" . $image_name;

    if (move_uploaded_file($_FILES['slide_image']['tmp_name'], $target)) {
            $stmt = $conn->prepare("INSERT INTO slider (title, subtitle, button_text, button_link, image) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $title, $subtitle, $button_text, $button_link, $image_name);
            $stmt->execute();
            $stmt->close();
            header("Location: index.php?success=1");
            exit;
        } else {
            echo "<p style='color:red;text-align:center;'>Image upload failed!</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add New Slide</title>
    <link rel="stylesheet" href="../../assets/css/admin.css">
</head>
<body>
<!-- Form -->
<div class="admin-form">
    <h2>Add New Slide</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <label>Title:</label>
        <input type="text" name="title">

        <label>Subtitle:</label>
        <input type="text" name="subtitle">

        <label>Button Text:</label>
        <input type="text" name="button_text">

        <label>Button Link:</label>
        <input type="url" name="button_link">

        <label>Slide Image:</label>
        <input type="file" name="slide_image">

        <button type="submit">Add Slide</button>
    </form>
</div>
</body>
</html>
<?php include "../../includes/admin-footer.php"; ?>