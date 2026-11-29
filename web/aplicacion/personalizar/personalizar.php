<?php

include_once(dirname(__FILE__) . "../../../cabecera.php");

//Si no hay Usuario no puede ascedder a la pagina
if(!$acceso->hayUsuario()){ header("Location:"."../../../index.php");exit;}
//Si no tiene permiso 1 no puede ascceder a personalizar
if(!$acceso->puedePermiso(1)){paginaError("No tienes Permisos para Acceder a esta Sección");exit;}

//Obtenemos el valor de la Cookie si no está creada se le asigna Blanco
// y negro por defecto

$nick   = $acceso->getNick(); //el nombre de la cokie de cada usuario con su nick
$cFondo = "Fondo_".$nick;
$cTexto = "Texto_".$nick;

$fondo=(!isset($_COOKIE[$cFondo]))?"white":$_COOKIE[$cFondo];
$texto=(!isset($_COOKIE[$cTexto]))?"black":$_COOKIE[$cTexto];
//Creamos las Dos cookieas con sus valores correspondientes
setcookie($cFondo, $fondo, time()+60*60*24, "/");
setcookie($cTexto, $texto, time()+60*60*24, "/");

//controlador
$barra=[
   [
    "TEXTO"=> "inicio",
    "ENLACE"=>"./index.php"],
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
        setCookie($cFondo,$fondo);
        setCookie($cTexto,$texto);
      
        ?><?php
        
        
    }


    
$usuario=getenv("MYSQL_USER");

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera($fondo,$texto);
finCabecera();
inicioCuerpo("2DAW APLICACION",$barra);
cuerpo();  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera($fondo,$texto) 
{?>
     <!--Cambiamos los Colres del fondo y texto -->
        <style>
               #documento {
                    background-color:<?=$fondo?>;
                    color: <?= $texto?>;
                }
        </style><?php

}

//vista
function cuerpo()
{
?>

   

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