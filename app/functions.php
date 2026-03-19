<?php
function getTitle():string{
    $page = ucfirst(basename($_SERVER['SCRIPT_NAME'], '.php'));
    return 'Techblog - ' .$page;
}

function redirect($url):void{
    header('Location: ' .$url);
    exit();
}

function saveMessage(){
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = $_POST['name'] ?? ''; 
        $email = $_POST['email'] ?? '';
        $message = $_POST['message'] ?? '';

        if (empty($name) || empty($email) || empty($message)){
            echo "Vypln vsetko";
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "Email nema spravny format";
            return;
        }

        $zaznam = "-------------------" .PHP_EOL;
        $zaznam = "Meno: $name" .PHP_EOL;
        $zaznam = "Email: $email" .PHP_EOL;
        $zaznam = "Sprava: $message" .PHP_EOL;
        $zaznam = "Datum: ". date("Y-m-d H:i:s") .PHP_EOL;

        file_put_contents("../../storage/messages.txt", $zaznam, FILE_APPEND);
        echo "Sprava bola ulozena";
    }
}
?>