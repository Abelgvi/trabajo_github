<?php 
//creo la conexion y la consulta a la bd

/**
 * conexion.php
 *
 * Proporciona la función getPDO() que devuelve una instancia de PDO lista para usar.
 * Este archivo solo crea y devuelve la conexión; no debe ejecutar consultas por sí mismo.
 *
 * Uso:
 *   require_once __DIR__ . '/conexion.php';
 *   $pdo = getPDO();
 *
 * Si quieres cambiar los parámetros de conexión en tiempo de ejecución puedes pasar
 * un array con las claves: host, name, user, pass, charset.
 */

declare(strict_types=1);

// Valores por defecto — ajústalos si lo necesitas.
if (!defined('DB_HOST')) define('DB_HOST', '127.0.0.1');
if (!defined('DB_NAME')) define('DB_NAME', 'dwes');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');

/**
 * Devuelve una instancia de PDO configurada.
 *
 * @param array $config Opcional: ['host','name','user','pass','charset']
 * @return PDO
 * @throws PDOException si la conexión falla
 */
function getPDO(array $config = []): PDO
{
	$host = $config['host'] ?? DB_HOST;
	$db   = $config['name'] ?? DB_NAME;
	$user = $config['user'] ?? DB_USER;
	$pass = $config['pass'] ?? DB_PASS;
	$charset = $config['charset'] ?? 'utf8mb4';

	$dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', $host, $db, $charset);

	$options = [
		PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
		PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
		PDO::ATTR_EMULATE_PREPARES   => false,
	];

	return new PDO($dsn, $user, $pass, $options);
}
?>

