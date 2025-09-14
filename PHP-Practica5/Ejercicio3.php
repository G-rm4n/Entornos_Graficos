<?php
    if(!empty($_POST)){
        $mailAmigo=trim($_POST["email"]);
        $nombreRecomendante=trim($_POST["nombre"]);
        $mensajeOpcional=trim($_POST["mensaje"]);
        $asunto="recomendacion de sitio web de parte de $nombreRecomendante";
        $cuerpo="
                        <html>
                        <head>
                        <title>$nombreRecomendante te recomienda este sitio web</title>
                        </head>
                        <body>
                        <h2>
                        $nombreRecomendante le pareceria genial que visites este sitio
                        </h2>
                        <p>
                        Link del sitio web:<a href='https://unSitio.com'>link</a>
                        <br>";
        if(!empty($mensajeOpcional)){
            $cuerpo.="Mensaje adjunto: $mensajeOpcional";
        }

        $cuerpo.="
                        </p>
                        </body>
                        </html>
                        ";

        $headers = "MIME-Version:1.0\r\n";
        $headers .= "Content-type:text/html; charset=iso-8859-1\r\n";
        $headers .="From: Remitente <no-reply@localhost.com>\r\n";

        if(!empty($mailAmigo) && !empty($nombreRecomendante)){
            mail($mailAmigo,$asunto,$cuerpo,$headers);
            exit();
        }  else{
            header("location: ejercicio3.php");
            exit();
        }

    } else{
        ?>
            <form action="" method="POST">
                <div>
                    <label for="nombre">tu nombre:</label>
                    <input type="text" name="nombre" placeholder="tuNombre">
                </div>

                <br>

                <div>
                    <label for="email">Mail de amigo:</label>
                    <input type="email" name="email" placeholder="emailDeTuAmigo">
                </div>
                
                <br>

                <div>
                    <label for="mensaje">Mensaje(opcional):</label>
                    <textarea name="mensaje"></textarea>
                </div>

                <br>

                <input type="submit">

            </form>
        <?php
    }
?>