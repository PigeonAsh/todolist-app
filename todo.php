<?php

    $todos= [];

    function simpanData($daftar_tugas) {
        file_put_contents("todo.txt", serialize($daftar_tugas));
        header("location:todo.php"); 
    }

    if(file_exists("todo.txt")) {
        $file = file_get_contents("todo.txt");
        $todos = unserialize($file);
    }

    //cek data yang dikirim
     if(isset($_POST["tugas"])) {
        $data = $_POST["tugas"];
        $prioritas = $_POST["prioritas"];

        $todos[] = [
            "tugas" => $data,
            "prioritas" => $prioritas,
            "status" => 0,
        ];

        simpanData($todos);
     }    

     //cek apakah ada get status?
    if(isset($_GET["status"])) {
        $todos[$_GET["key"]]["status"] = $_GET["status"];
        simpanData($todos);
    }

    //cek apakah ada get hapus?
    if(isset($_GET['hapus'])) {
        unset($todos[$_GET['key']]);
        simpanData($todos);
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Task</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="utama">
    <h1>My Task</h1>
    <!-- Form Input Todo -->
    <form action="" method="POST">
        <input type="text" name="tugas">
        <select name="prioritas" id="">
            <option value="high">High</option>
            <option value="medium">Medium</option>
            <option value="low">Low</option>
        </select>
        <button type="submit">Submit</button>
    </form>

    <!-- List Todo -->
     <ul>
        <?php foreach($todos as $key => $value): ?>
        <li>
            <input type="checkbox" name="todo" onclick="window.location.href='todo.php?status=<?php echo($value['status']==1)? '0':'1'; ?>&key=<?php echo $key ;?>'" <?php if($value['status']==1) echo 'checked'; ?>>
            <label>
                <?php
                if($value['status']==1) {
                    echo "<del>".$value['tugas']." - <span class='".$value['prioritas']."'>".$value['prioritas']."</span></del>";
                } else{
                    echo $value['tugas'] . " - <span class='".$value['prioritas']."'>".$value['prioritas']."</span>";
                }
                ?>
            </label>
            <a href="todo.php?hapus=1&key=<?php echo $key ;?>" onclick="return confirm('Apakah kamu yakin hapus data ini?')">Hapus</a>
        </li>
        <?php endforeach; ?>
     </ul>
</div>
</body>
</html>