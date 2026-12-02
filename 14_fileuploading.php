<?php
$target_dir = __DIR__ . "/media";

if(isset($_POST["submit"])) {
    $file = $_FILES['fileToUpload'];
    $file_name = $file['name'];
    $file_tmp = $file['tmp_name'];
    $file_dir = "$target_dir/$file_name";

    if ($file['size'] < 500 * 10^3) {
        $allowed_file_extensions = ["png", "jpg"];

        $file_extension = explode(".", $file_name);
        $file_extension = strtolower(end($file_extension));

        if (in_array($file_extension, $allowed_file_extensions)) {
            move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $file_dir);
        } else {
            echo "Otillåten fil-ändelse!";
        }
    } else {
        echo "Filen är för stor!";
    }
}
?>


<form action="<?= $_SERVER['PHP_SELF'] ?>" method="post" enctype="multipart/form-data">
    <input type="file" name="fileToUpload">
    <input type="submit" value="Skicka" name="submit">
</form>