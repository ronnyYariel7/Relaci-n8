<?php
include "../../scripts/clases/Acceso.php";

$acceso=new Acceso();
if(!$acceso->hayUsuario()) header("Location:"."../../../index.php");

include_once(dirname(__FILE__) . "../../../cabecera.php");
//controlador
$barra=[
    [
    "TEXTO"=> "inicio",
    "ENLACE"=>"/index.php"],
      [
        "TEXTO"=> "Personalizar ",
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
    echo "Login Correctamente";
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