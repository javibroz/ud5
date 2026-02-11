<?php
/* Lembrar quitar isto ao probar o scripts sen erros */
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="es" xml:lang="es">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
        <title>Operacións BD</title>
    </head>

    <body>
        <div><a href='<?php $_SERVER['DOCUMENT_ROOT']?>/UD5/MVC_exemplo_exame/public/index.php?paxina=alta_alumno'>Alta Alumno</a></div>
    <?php 

        if ($listadoAlumnos){
            echo "<table border='1'>";
            foreach($listadoAlumnos as $alumno) {
                echo '<tr>';
                printf("<td>%s->Datos Completos:%s</td>",htmlentities($alumno->getNome()),$alumno->revisarDatos()==1 ? 'SI' : 'NON');
                echo '</tr>';
            }
            echo '</table>';
        }
        else {
            echo "Non hai datos que amosar!!!!";
        }
        printf("<h3>Número de participantes:%s",$numAlumnos);  // Ten que ir despois xa que soamente o sabemos cando se crean os obxectos da clase Alumno      
        
    ?>        
    </body>    
</html>

