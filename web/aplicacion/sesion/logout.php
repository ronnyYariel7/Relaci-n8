<?php

include_once(dirname(__FILE__) . "../../../cabecera.php");

//controlador
$barra=[
    [
    "TEXTO"=> "inicio",
    "ENLACE"=>"/index.php"],
      [
        "TEXTO"=> "Personalizar",
        "ENLACE"=> "/aplicacion/personalizar/personalizar.php"
    ],
      [
        "TEXTO"=> "VerTexto",
        "ENLACE"=> "/aplicacion/texto/VerTextos.php"
    ], 
];

//Para Cerrar la Sesión del Usuario
if(isset($_POST["btcerrarSesion"])){
    $acceso->quitarRegistroUsuario();
    header("Location:"."../../index.php");exit();
}



$usuario=getenv("MYSQL_USER");

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("2DAW APLICACION",$barra);
cuerpo();  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera() 
{}

//vista
function cuerpo()
{
?>
   
    
<?php
    
}


