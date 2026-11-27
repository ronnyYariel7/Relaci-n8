<?php
include_once(dirname(__FILE__) . "/cabecera.php");
//controlador
$barra=[
    [
    "TEXTO"=> "inicio",
    "ENLACE"=>"/index.php"],
      [
        "TEXTO"=> "Personalizar ",
        "ENLACE"=> "/aplicacion/personalizar/index.php"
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
    login();
}


function login(){

?>
  <form action="./cabecera.php" method="get" class="mi-formulario">
      <label for="">Usuario:</label>
      <input type="text" name="user"><br>
      <label for="">Contraseña:</label>
      <input type="text" name="password"><br>
      <button type="submit" name="btLogin">Acceder</button>

  </form>
<?php
}