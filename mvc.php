<?php

if ($argc < 3) {
    echo "Uso: php mvc.php create NombreProyecto\n";
    exit;
}

$command = $argv[1];
$project = $argv[2];

if ($command == "create") {

    // =========================
    // CREAR CARPETA PRINCIPAL
    // =========================
    //mkdir($project);

	$basePath = getcwd();

	mkdir("$basePath/$project");

    // =========================
    // CREAR ESTRUCTURA MVC
    // =========================
    mkdir("$basePath/$project/Config");
    mkdir("$basePath/$project/Controller");
    mkdir("$basePath/$project/Model");
    mkdir("$basePath/$project/View");

    mkdir("$basePath/$project/View/Errors");

    mkdir("$basePath/$project/Core");
    mkdir("$basePath/$project/Entities");
    mkdir("$basePath/$project/BD");
    mkdir("$basePath/$project/Helpers");

    mkdir("$basePath/$project/Public");


    // =========================
    // ARCHIVO INDEX PRINCIPAL
    // =========================
    $index = <<<'PHP'
<?php

require_once "Config/config.php";

session_start();

$url = (isset($_GET['url']) && $_GET['url'] != '')
    ? strtolower($_GET['url'])
    : 'index';

$accion = (isset($_GET['accion']) && $_GET['accion'] != '')
    ? strtolower($_GET['accion'])
    : 'inicio';

$id = (isset($_GET['id']) && $_GET['id'] != '')
    ? $_GET['id']
    : null;

$ruta = "Controller/".$url."Controller.php";

if(file_exists($ruta)){

    require_once $ruta;

    $controlador = ucfirst($url)."Controller";
    $controller = new $controlador();

    if(method_exists($controller, $accion)){

        if($id){
            $controller->$accion($id);
        }else{
            $controller->$accion();
        }

    }else{

        $error = "Accion no encontrada";
        require_once "View/Errors/404.php";

    }

}else{

    $error = "Controlador no encontrado";
    require_once "View/Errors/404.php";

}
PHP;

    file_put_contents("$basePath/$project/index.php", $index);

    // =========================
    // ARCHIVO .HTACCESS
    // =========================
    $htaccess = <<<'HTACCESS'
RewriteEngine On
Options All -Indexes

RewriteCond %{REQUEST_URI} !\.(css|js|png|jpg|jpeg|gif|svg|woff|woff2|ttf|eot)$ [NC]

RewriteRule ^$ index.php [L]

RewriteRule ^([a-zA-Z0-9ñÑ-]+)/?([a-zA-Z0-9ñÑ-]+)?/?([a-zA-Z0-9ñÑ-]+)?$ index.php?url=$1&accion=$2&id=$3 [QSA,L]
HTACCESS;

    file_put_contents("$basePath/$project/.htaccess", $htaccess);

    // =========================
    // CONFIGURACION GENERAL
    // =========================
$relativePath = str_replace(
    "C:/wamp64/www/",
    "",
    str_replace("\\", "/", $basePath)
);	
    $config = <<<PHP
<?php

define("BASE_URL", "http://localhost/$relativePath/$project/Public/");
define("APP_NAME", "$project");
define('DB_SERVIDOR', '');
define('DB_USER', '');
define('DB_CLAVE', '');
define('DB_NOMBRE', '');


PHP;

    file_put_contents("$basePath/$project/Config/config.php", $config);

    // =========================
    // CONTROLADOR PRINCIPAL
    // =========================
    $controller = <<<'PHP'
<?php

class IndexController{

    public function inicio(){

        require_once "View/index.php";

    }

}
PHP;

    file_put_contents("$basePath/$project/Controller/indexController.php", $controller);

// =======================
// conexion bases de datos:
// ========================
$conexion = <<<'PHP'
<?php
    require_once "config/config.php";
    class Conectar{
        protected  $conexion;

        public function __construct(){
            try{
                $this->conexion = new PDO("mysql:host=".DB_SERVIDOR.";dbname=".DB_NOMBRE.";charset=utf8",DB_USER,DB_CLAVE);
                $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);          
            }catch (PDOException $e) {
                die("Fallo: ".$e->getMessage());
            }
        }

        protected function getConexion() {
            return $this->conexion;
        }
    }
PHP;
    file_put_contents("$basePath/$project/Core/BaseDatos.php", $conexion);
//==============================
//Modelo
//==============================
$modelo = <<<'PHP'
<?php
require_once "core/BaseDatos.php";
//require_once "entities/; Añadir entidad
class Model extends Conectar{
    public function __construct(){
        parent::__construct();
    }
    //READ
    public function findById($id){
        try{
            $sql = "select * from tabla where campo = :id";				
            $sentencia = $this->conexion->prepare($sql);
            $sentencia->bindParam(':id', $id);						
            $sentencia->execute();			
            $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);	
            if($resultado){ 
                //objeto                
                return //$objeto;
            }else{
                return null;
            }
        }catch(Exception $e){
            die($e->getMessage());
        }
    }    
    public function findAll(){

        try{           
            $sql = "select * from tabla"; 
            $consulta =  $this->conexion->prepare($sql);
            $consulta->execute();	
            $resultados = $consulta->fetchAll(PDO::FETCH_ASSOC);                           
            $lista = [];
            foreach ($resultados as $fila) {
                //objeto                
                $lista[] = //objeto;
            }
            return $lista;
        }catch(Exception $e){
            die($e->getMessage());
        }
    }
    //CREATE
    public function create(Objeto $objeto){
        try{
            $sql = "INSERT INTO tabla (campo1, campo2) VALUES (:valor1, :valor2)";
            $sentencia = $this->conexion->prepare($sql);	
            $sentencia->bindValue(':valor1', $objeto->getValor1());		
            $sentencia->bindValue(':valor2',$objeto->getValor2());	
            $sentencia->execute();
            $result = $this->conexion->lastInsertId();
            return $result;
        }catch(Exception $e){
            die($e->getMessage());
        }
    } 
    public function update(Objeto $objeto){
        try{
            $sql = "UPDATE tabla SET valor1 = :valor1 WHERE valorID = :id";
            $sentencia = $this->conexion->prepare($sql);	
            $sentencia->bindValue(':valor1', $objeto->getValor1);		            
            $sentencia->bindValue(':id', $estudiante->getEstudianteId());		            
            $sentencia->execute();
            return($sentencia->rowCount() > 0) ? true : false;
        }catch(Exception $e){
            die($e->getMessage());
        }
    }     
}    
PHP;
    file_put_contents("$basePath/$project/Model/Modelo.php", $modelo);
//=========================
//template
//=========================

$template = <<<'HTML'
<?php
    include "core/ti.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document plantilla</title>
</head>
<body>
    <?php startblock('article') ?>
    <?php endblock() ?>  
</body>
</html>
HTML;
    file_put_contents("$basePath/$project/Public/Plantilla.html", $template);




    // =========================
    // VISTA PRINCIPAL
    // =========================
    $view = <<<'HTML'
<?php 
require_once "public/plantilla.html";
startblock('article');
?>
    <h1>Proyecto MVC funcionando correctamente 🚀</h1>
<?php  endblock();?>

HTML;

    file_put_contents("$basePath/$project/View/index.php", $view);

$ti = <<<'PHP'
<?php

/*

php Template Inheritance
------------------------
Version: 0.9.0
Released: Wed Mar 30 00:50:57 2022 -0400
Website: http://arshaw.com/phpti/
Author: Adam Shaw (http://arshaw.com/)
Released under the MIT License (license.txt)

*/


$GLOBALS['_ti_base'] = null;
$GLOBALS['_ti_stack'] = null;


function emptyblock($name) {
	$trace = _ti_callingTrace();
	_ti_init($trace);
	_ti_insertBlock(
		_ti_newBlock($name, null, $trace)
	);
}


function startblock($name, $filters=null) {
	$trace = _ti_callingTrace();
	_ti_init($trace);
	$stack =& $GLOBALS['_ti_stack'];
	$stack[] = _ti_newBlock($name, $filters, $trace);
}


function endblock($name=null) {
	$trace = _ti_callingTrace();
	_ti_init($trace);
	$stack =& $GLOBALS['_ti_stack'];
	if ($stack) {
		$block = array_pop($stack);
		if ($name && $name != $block['name']) {
			_ti_warning("startblock('{$block['name']}') does not match endblock('$name')", $trace);
		}
		_ti_insertBlock($block);
	}else{
		_ti_warning(
			$name ? "orphan endblock('$name')" : "orphan endblock()",
			$trace
		);
	}
}


function superblock() {
	if ($GLOBALS['_ti_stack']) {
		echo getsuperblock();
	}else{
		_ti_warning(
			"superblock() call must be within a block",
			_ti_callingTrace()
		);
	}
}


function getsuperblock() {
	$stack =& $GLOBALS['_ti_stack'];
	if ($stack) {
		$hash =& $GLOBALS['_ti_hash'];
		$block = end($stack);
		if (isset($hash[$block['name']])) {
			return implode(
				_ti_compile(
					$hash[$block['name']]['block'],
					ob_get_contents()
				)
			);
		}
	}else{
		_ti_warning(
			"getsuperblock() call must be within a block",
			_ti_callingTrace()
		);
	}
	return '';
}


function flushblocks() {
	$base =& $GLOBALS['_ti_base'];
	if ($base) {
		$stack =& $GLOBALS['_ti_stack'];
		$level =& $GLOBALS['_ti_level'];
		while ($block = array_pop($stack)) {
			_ti_warning(
				"missing endblock() for startblock('{$block['name']}')",
				_ti_callingTrace(),
				$block['trace']
			);
		}
		while (ob_get_level() > $level) {
			ob_end_flush(); // will eventually trigger bufferCallback
		}
		$base = null;
		$stack = null;
	}
}


function blockbase() {
	_ti_init(_ti_callingTrace());
}


function _ti_init($trace) {
	$base =& $GLOBALS['_ti_base'];
	if ($base && !_ti_inBaseOrChild($trace)) {
		flushblocks(); // will set $base to null
	}
	if (!$base) {
		$base = array(
			'trace' => $trace,
			'filters' => null, // purely for compile
			'children' => array(),
			'start' => 0, // purely for compile
			'end' => null
		);
		$GLOBALS['_ti_level'] = ob_get_level();
		$GLOBALS['_ti_stack'] = array();
		$GLOBALS['_ti_hash'] = array();
		$GLOBALS['_ti_end'] = null;
		$GLOBALS['_ti_after'] = '';
		ob_start('_ti_bufferCallback');
	}
}


function _ti_newBlock($name, $filters, $trace) {
	$base =& $GLOBALS['_ti_base'];
	$stack =& $GLOBALS['_ti_stack'];
	while ($block = end($stack)) {
		if (_ti_isSameFile($block['trace'], $trace)) {
			break;
		}else{
			array_pop($stack);
			_ti_insertBlock($block);
			_ti_warning(
				"missing endblock() for startblock('{$block['name']}')",
				_ti_callingTrace(),
				$block['trace']
			);
		}
	}
	if ($base['end'] === null && !_ti_inBase($trace)) {
		$base['end'] = ob_get_length();
	}
	if ($filters) {
		if (is_string($filters)) {
			$filters = preg_split('/\s*[,|]\s*/', trim($filters));
		}
		else if (!is_array($filters)) {
			$filters = array($filters);
		}
		foreach ($filters as $i => $f) {
			if ($f && !is_callable($f)) {
				_ti_warning(
					is_array($f) ?
						"filter " . implode('::', $f) . " is not defined":
						"filter '$f' is not defined", // TODO: better messaging for methods
					$trace
				);
				$filters[$i] = null;
			}
		}
	}
	return array(
		'name' => $name,
		'trace' => $trace,
		'filters' => $filters,
		'children' => array(),
		'start' => ob_get_length()
	);
}


function _ti_insertBlock($block) { // at this point, $block is done being modified
	$base =& $GLOBALS['_ti_base'];
	$stack =& $GLOBALS['_ti_stack'];
	$hash =& $GLOBALS['_ti_hash'];
	$end =& $GLOBALS['_ti_end'];
	$block['end'] = $end = ob_get_length();
	$name = $block['name'];
	if ($stack || _ti_inBase($block['trace'])) {
		$block_anchor = array(
			'start' => $block['start'],
			'end' => $end,
			'block' => $block
		);
		if ($stack) {
			// nested block
			$stack[count($stack)-1]['children'][] =& $block_anchor;
		}else{
			// top-level block in base
			$base['children'][] =& $block_anchor;
		}
		$hash[$name] =& $block_anchor; // same reference as children array
	}
	else if (isset($hash[$name])) {
		if (_ti_isSameFile($hash[$name]['block']['trace'], $block['trace'])) {
			_ti_warning(
				"cannot define another block called '$name'",
				_ti_callingTrace(),
				$block['trace']
			);
		}else{
			// top-level block in a child template; override the base's block
			$hash[$name]['block'] = $block;
		}
	}
}


function _ti_bufferCallback($buffer) {
	$base =& $GLOBALS['_ti_base'];
	$stack =& $GLOBALS['_ti_stack'];
	$end =& $GLOBALS['_ti_end'];
	$after =& $GLOBALS['_ti_after'];
	if ($base) {
		while ($block = array_pop($stack)) {
			_ti_insertBlock($block);
			_ti_warning(
				"missing endblock() for startblock('{$block['name']}')",
				_ti_callingTrace(),
				$block['trace']
			);
		}
		if ($base['end'] === null) {
			$base['end'] = strlen($buffer);
			$end = null; // todo: more explanation
			// means there were no blocks other than the base's
		}
		$parts = _ti_compile($base, $buffer);
		// remove trailing whitespace from end
		$i = count($parts) - 1;
		$parts[$i] = rtrim($parts[$i]);
		// if there are child template blocks, preserve output after last one
		if ($end !== null) {
			$parts[] = substr($buffer, $end);
		}
		// for error messages
		$parts[] = $after;
		return implode($parts);
	}else{
		return '';
	}
}


function _ti_compile($block, $buffer) {
	$parts = array();
	$previ = $block['start'];
	foreach ($block['children'] as $child_anchor) {
		$parts[] = substr($buffer, $previ, $child_anchor['start'] - $previ);
		$parts = array_merge(
			$parts,
			_ti_compile($child_anchor['block'], $buffer)
		);
		$previ = $child_anchor['end'];
	}
	if ($previ != $block['end']) {
		// could be a big buffer, so only do substr if necessary
		$parts[] = substr($buffer, $previ, $block['end'] - $previ);
	}
	if ($block['filters']) {
		$s = implode($parts);
		foreach ($block['filters'] as $filter) {
			if ($filter) {
				$s = call_user_func($filter, $s);
			}
		}
		return array($s);
	}
	return $parts;
}


function _ti_warning($message, $trace, $warning_trace=null) {
	if (error_reporting() & E_USER_WARNING) {
		if (defined('STDIN')) {
			// from command line
			$format = "\nWarning: %s in %s on line %d\n";
		}else{
			// from browser
			$format = "<br />\n<b>Warning</b>:  %s in <b>%s</b> on line <b>%d</b><br />\n";
		}
		if (!$warning_trace) {
			$warning_trace = $trace;
		}
		$s = sprintf($format, $message, $warning_trace[0]['file'], $warning_trace[0]['line']);
		if (!$GLOBALS['_ti_base'] || _ti_inBase($trace)) {
			echo $s;
		}else{
			$GLOBALS['_ti_after'] .= $s;
		}
	}
}


/* backtrace utilities
------------------------------------------------------------------------*/


function _ti_callingTrace() {
	$trace = debug_backtrace();
	foreach ($trace as $i => $location) {
		if ($location['file'] !== __FILE__) {
			return array_slice($trace, $i);
		}
	}
}


function _ti_inBase($trace) {
	return _ti_isSameFile($trace, $GLOBALS['_ti_base']['trace']);
}


function _ti_inBaseOrChild($trace) {
	$base_trace = $GLOBALS['_ti_base']['trace'];
	return
		$trace && $base_trace &&
		_ti_isSubtrace(array_slice($trace, 1), $base_trace) &&
		$trace[0]['file'] === $base_trace[count($base_trace)-count($trace)]['file'];
}


function _ti_isSameFile($trace1, $trace2) {
	return
		$trace1 && $trace2 &&
		$trace1[0]['file'] === $trace2[0]['file'] &&
		array_slice($trace1, 1) === array_slice($trace2, 1);
}


function _ti_isSubtrace($trace1, $trace2) { // is trace1 a subtrace of trace2
	$len1 = count($trace1);
	$len2 = count($trace2);
	if ($len1 > $len2) {
		return false;
	}
	for ($i=0; $i<$len1; $i++) {
		if ($trace1[$len1-1-$i] !== $trace2[$len2-1-$i]) {
			return false;
		}
	}
	return true;
}


PHP;
    file_put_contents("$basePath/$project/Core/ti.php", $ti);

    // =========================
    // PAGINA 404
    // =========================
    $error404 = <<<'HTML'
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Error 404</title>
</head>
<body>
    <h1>Error 404</h1>
    <p>La pagina solicitada no existe.</p>
</body>
</html>
HTML;

    file_put_contents("$project/View/Errors/404.php", $error404);

    // =========================
    // MENSAJE FINAL
    // =========================
    echo "=====================================\n";
    echo " PROYECTO MVC CREADO CORRECTAMENTE \n";
    echo "=====================================\n";
    echo " Proyecto: $project\n";
    echo " URL: http://localhost/$basePath/$project/Public/\n";
}

if ($command == "make:controller") {

$controller = <<<PHP
<?php
class {$project}Controller {
    public function inicio(){
        require_once "View/{$project}/index.php";
    }
}
PHP;
    file_put_contents("Controller/{$project}Controller.php", $controller);
    echo "=====================================\n";
    echo " CONTROLADOR CREADO CORRECTAMENTE \n";
    echo "=====================================\n";
    echo " Controller: {$project}Controller.php\n";
}