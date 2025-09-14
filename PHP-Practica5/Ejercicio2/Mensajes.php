<?php
    if(isset($_SESSION["mensajeConfirmacion"])){
        ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Mensaje enviado correctamente.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php
        unset($_SESSION["mensajeConfirmacion"]);
    } else if(isset($_SESSION["mensajeError1"])){
        ?>
          <div class="alert alert-warning alert-dismissible fade show" role="alert">
                No puedes enviar campos vacios.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>  
        <?php
        unset($_SESSION["mensajeError1"]);
    }
?>
