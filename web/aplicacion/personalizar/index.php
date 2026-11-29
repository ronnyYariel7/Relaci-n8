<?php

include_once(dirname(__FILE__) . "../../../cabecera.php");


if(!$acceso->hayUsuario()) header("Location:"."/../../../index.php");

// colores del usuario 
$nick       = $acceso->getNick();
$colorFondo = $_COOKIE["Fondo_".$nick] ?? "white";
$colorTexto = $_COOKIE["Texto_".$nick] ?? "black";
if(!in_array($colorFondo,COLORESFONDO)) $colorFondo="white";
if(!in_array($colorTexto,COLORESTEXTO)) $colorTexto="black";


$cContador="Contador_".$acceso->getNick();

$cont=(isset($_COOKIE[$cContador])?($_COOKIE[$cContador])+1:1);
setcookie($cContador,$cont);


//controlador
$barra=[
    [
    "TEXTO"=> "inicio",
    "ENLACE"=>"./index.php"],
      [
        "TEXTO"=> "Personalizar",
        "ENLACE"=> "/aplicacion/personalizar/personalizar.php"
    ],
      [
        "TEXTO"=> "VerTexto",
        "ENLACE"=> "/aplicacion/texto/VerTextos.php"
    ],

    
];


$usuario=getenv("MYSQL_USER");

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera($colorFondo,$colorTexto);
finCabecera();
inicioCuerpo("2DAW APLICACION",$barra);
cuerpo($cont);  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera($colorFondo,$colorTexto) 
{?>
     <!--Cambiamos los Colres del fondo y texto -->
        <style>
               #documento {
                    background-color:<?=$colorFondo?>;
                    color: <?= $colorTexto?>;
                }
        </style><?php
}

//vista
function cuerpo($cont)
{
?>
     
<?php
    echo "Has Accedido a la Página ".$cont." Veces";
    
}


function login(){

?>
  <form action="cabecera.php" method="post" class="mi-formulario">
      <label for="">Usuario:</label>
      <input type="text" name="user"><br>
      <label for="">Contraseña:</label>
      <input type="text" name="password"><br>
      <button type="submit" name="btLogin">Acceder</button>
  </form>
<?php
}