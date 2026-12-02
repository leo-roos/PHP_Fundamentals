<?php
$dir = __DIR__ . "/user_files";

$items = scandir($dir);
$items = array_filter($items, fn($value) => $value != "." && $value  != "..");
$items = array_values($items);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php foreach ($items as $key => $value): ?>
    <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
        <input type="hidden" name="file" value="<?= htmlspecialchars($key) ?>">
        <input type="submit" value="Öppna fil <?= htmlspecialchars($value) ?>">
    </form>
    <?php endforeach;

$chosenFile = "-1";
$chosenFileContents = "";
if(isset($_GET["file"])) {
    $chosenFile = filter_var($_GET["file"], FILTER_SANITIZE_NUMBER_INT);
    $fileName = "$dir/" . ($chosenFile + 1) . ".txt";
    if (file_exists($fileName)) {
        $fileSize = filesize($fileName);
    
        if ($fileSize > 0) {
            $file = fopen($fileName, "r");
            $chosenFileContents = fread($file, $fileSize);
            fclose($file);
        } else {
            $chosenFileContents = "";
        }
    } else {
        echo "Filen hittades inte.";
    }

    
    if(isset($_GET["submit"]) && isset($_GET["file-content"])) {
        $chosenFile = filter_var($_GET["file"], FILTER_SANITIZE_NUMBER_INT);
        $fileContent = $_GET["file-content"];

        $chosenFileContents = $fileContent;
        $file = fopen($fileName, "w");
        fwrite($file, $fileContent);
        fclose($file);
    }
}


?>
    <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
        <input type="hidden" name="file" value="<?= htmlspecialchars($chosenFile) ?>">
        <textarea name="file-content"><?php echo htmlspecialchars($chosenFileContents) ?></textarea>
        <input type="submit" value="Skicka" name="submit">
    </form>
</body>

</html>