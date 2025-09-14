<?php
    if(!empty($_POST)){
        $mail=trim($_POST["mail"]);
        $asunto=trim($_POST["asunto"]);
        $cuerpo=trim($_POST["cuerpo"]);

        if(!empty($mail) && !empty($asunto) && !empty($cuerpo)){
            mail($mail,$asunto,$cuerpo);
            echo "email enviado.";
            exit();
        }else{
            echo "error, no has completado los campos...";
            unset($_POST);
            header("location: Ejercicio1.php");
            exit();
        }
    }else{
        ?>
        <form action="" method="POST">
            <div>
                <label for="mail">Email</label>
                <input type="email" name="mail" placeholder="Mail">
            </div>

            <div>
                <label for="asunto">asunto</label>
                <input type="text">
            </div>

            <div>
                <label for="cuerpo">mensaje</label>
                <textarea name="cuerpo">Tu mensaje</textarea>
            </div>

            <input type="submit">
        </form>
        <?php
    }
?>