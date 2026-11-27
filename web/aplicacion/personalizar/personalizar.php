<?php
include "../../scripts/clases/Acceso.php";
//Obtenemos el valor de la Cookie si no está creada se le asigna Blanco
// y negro por defecto
$fondo=(!isset($_COOKIE["Fondo"]))?"white":$_COOKIE["Fondo"];
$texto=(!isset($_COOKIE["Texto"]))?"black":$_COOKIE["Texto"];
//Creamos las Dos cookieas con sus valores correspondientes
setCookie("Fondo",$fondo);
setCookie("Texto",$texto);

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

/**
 * Verificamos los Colores que ha selecionado el usuario
 */
if(isset($_POST["btColores"]))
    {
        $fondo=$_POST["colorFondo"];
        $texto=$_POST["colorTexto"];

        //Actualizamos valores de las Cookies
        setCookie("Fondo",$fondo);
        setCookie("Texto",$texto);
      
        ?>
            
        <?php
        
        
    }

$acceso=new Acceso();
if(!$acceso->hayUsuario()) header("Location:"."./index.php");
include_once(dirname(__FILE__) . "../../../cabecera.php");


    
$usuario=getenv("MYSQL_USER");

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("2DAW APLICACION",$barra);
cuerpo($fondo,$texto);  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera() 
{}

//vista
function cuerpo($fondo,$texto)
{
?>

    <!--Cambiamos los Colres del fondo y texto -->
        <style>
               #documento {
                    background-color:<?=$fondo?>;
                    color: <?= $texto?>;
                }
        </style>

    <h1>Personalizar Página</h1><br><br>
<?php
     personalizar();
}


function personalizar(){
    ?>
    <form action="" method="post">
        <label for="">Selecionar Color Fondo:</label>
    <select name="colorFondo" id="">
        <?php 
        foreach(COLORESFONDO as $index=>$valor){
            ?><option value="<?= $valor ?>"><?= $valor ?></option><?php
        }
        ?>
    </select><br><br>
    <label for="">Selecionar Color Texto:</label>
    <select name="colorTexto" id="">
        <?php 
        foreach(COLORESTEXTO as $index=>$valor){
            ?><option value="<?= $valor ?>"><?= $valor ?></option><?php
        }
        ?>
    </select>
        <button type="submit" name="btColores">Confirmar</button>
    </form>

    <?php
}