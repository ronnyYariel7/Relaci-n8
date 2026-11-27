<?php 
include "scripts/clases/Acceso.php";
include "scripts/clases/ACLArray.php";
session_start();

const COLORESFONDO=["white","red","blue","green","black"];
const COLORESTEXTO=["white","red","blue","green","black"];



$acceso=new Acceso();
$arrayACL=new ACLArray();



if(isset($_GET["btLogin"])){
    $user=$_GET["user"];
    $password=$_GET["password"];
    

    if($arrayACL->esValido($user,$password)) {
       
        $codUsuario=$arrayACL->getCodUsuario($user);
        $nombre=$arrayACL->getNombre($codUsuario);
        $acceso->registrarUsuario($user,$nombre,$arrayACL->getPermisos($codUsuario));
        header("Location:"."./aplicacion/personalizar/index.php");
    }
    else {header("Location:"."./index.php");}
}



error_reporting(0);

date_default_timezone_set('Europe/Berlin');

define("RUTABASE", dirname(__FILE__));
//define("MODO_TRABAJO","produccion"); //en "produccion o en desarrollo
define("MODO_TRABAJO","desarrollo"); //en "produccion o en desarrollo

if (MODO_TRABAJO=="produccion")
    error_reporting(0);
    else 
        error_reporting(E_ALL);  

spl_autoload_register(function ($clase){
    $ruta=RUTABASE."/scripts/clases/";
    $fichero=$ruta."$clase.php";
    
    if (file_exists($fichero))
        {
            require_once($fichero);
        }
      else
        {
            throw new Exception("La clase $clase no se ha encontrado.");
        }
});

include(RUTABASE."/aplicacion/plantilla/plantilla.php");

//creo todos los objetos que necesita mi aplicación
