<?php
    require_once __DIR__ . "/classes/Student.php";
    require_once __DIR__ . "/classes/Teacher.php";

    $student1 = new Student("Jan", 18, "ZSK");
    $student2 = new Student("Anna", 17, "ZSŁ");
    $teacher1 = new Teacher("Adam", 43, "Biologia");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Uczniowie i nauczyciele</title>
</head>
<body>
    <h1>Uczniowie</h1>
    <h2>Informacje o użytkownikach</h2>

    <?php
        echo $student1->getInfo()."<br>";
        echo $student2->getInfo()."<br>";
    ?>
    <h2>Nauczyciele</h2>
    <?php
        echo $teacher1->getInfo()."<br>";
    ?>

    <h2>Informacje HTML - HEREDOC</h2>

    <?php  
        echo $student1->getHtml();
        echo $student2->getHtml();
        echo $teacher1->getHtml();
    ?>
</body>
</html>
