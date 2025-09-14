<?php

    session_start();

    if(!empty($_POST)){
        $mailConsultante=trim($_POST["email"]);
        $asunto=trim($_POST["asunto"]);
        $mensaje=trim($_POST["mensaje"]);
        $cuerpo="
                        <html>
                        <head>
                        <title>$asunto</title>
                        </head>
                        <body>
                        <p>
                        ".$mensaje."
                        </p>
                        </body>
                        </html>
                        ";


        $mailDestino="x@xxx.com";
        $headers = "MIME-Version:1.0\r\n";
        $headers .= "Content-type:text/html; charset=iso-8859-1\r\n";
        $headers .="From: Remitente <no-reply@localhost.com>\r\n";
        $headers .="Reply-To: $mailConsultante \r\n";

        if(!empty($mailConsultante) && !empty($asunto) && !empty($mensaje)){
            mail($mailDestino,$asunto,$cuerpo,$headers);
            $_SESSION["mensajeConfirmacion"]=1;
        }   else {
            $_SESSION["mensajeError1"]=1;
        }
        header("location: Ejercicio2.php");
        exit();
    } else {

    
    
    $_SESSION["mensajeError1"]=1;

    header("location: Ejercicio2.php");
    exit();

    };
?>