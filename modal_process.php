<!--modal_process.php-->
<?php 
    $message = "";

    include("database.php");

    if(isset($_POST["btnRegistrati"])){
        $username = filter_input(INPUT_POST,"username", FILTER_SANITIZE_SPECIAL_CHARS);
        $email = filter_input(INPUT_POST,"email", FILTER_SANITIZE_SPECIAL_CHARS);
        $password = filter_input(INPUT_POST,"password", FILTER_SANITIZE_SPECIAL_CHARS);

        if(empty($username) || empty($email) || empty($password)){
            $message = "perfavore riempi tutti i campi";
        }

        else{
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (username, email, password) 
                    VALUES ('$username', '$email', '$hash')";

            try{
                mysqli_query($conn,$sql);
                $message = "registrazione avvenuta con successo";
            }
            catch(mysqli_sql_exception){
                 $message =  "username o email gia in uso";
            }
        }
    }

    mysqli_close($conn);

    echo $message;
?>