<?php
include "../clases/RegistroTexto.php";
include_once(dirname(__FILE__) . "../../../cabecera.php");
//Comprobamos si inicio sesión
if(!$acceso->hayUsuario()){ header("Location:"."../../../index.php");exit;}


//controlador
$barra=[
    [
    "TEXTO"=> "inicio",
    "ENLACE"=>"../personalizar/index.php"],
      [
        "TEXTO"=> "Personalizar ",
        "ENLACE"=> "/aplicacion/personalizar/personalizar.php"
    ],
      [
        "TEXTO"=> "VerTexto",
        "ENLACE"=> "/aplicacion/texto/VerTextos.php"
    ],

];

//Creamos el array donde estaran los Objetos RegistroTexto
$texto=(!isset($_SESSION["texto"])?[]:$_SESSION["texto"]);

if(isset($_POST["btRegistrar"]))
    {
        $textoUsuario=$_POST["texto"];
        $obj=new RegistroTexto($textoUsuario);

        $texto[]=$obj;
        $_SESSION["texto"]=$texto;

        header("Location:"."VerTextos.php");
    }

if(isset($_POST["btLimpiar"]))
    {
        $texto=[];
         $_SESSION["texto"]=$texto;
    }

    
$usuario=getenv("MYSQL_USER");

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("2DAW APLICACION",$barra);
cuerpo($texto);  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera() 
{}

//vista
function cuerpo($texto)
{
?>

<?php
     formulario($texto);
}


function formulario($texto){
    ?>
        <form action="" method="post" class="mi-formulario">
            <label for="">Ingresar Texto:</label>
            <input type="text" name="texto">
            <button type="submit" name="btRegistrar">Registrar</button>
            <button type="submit" name="btLimpiar">Limpiar</button><br><br><br>

            <textarea name="textArea" class="mi-textarea" id=""><?php
                    foreach($texto as $obj=>$valor)
                        {
                            echo $valor->__toString()."\n";
                        }
                ?>
            </textarea>
        </form>

    <?php
}