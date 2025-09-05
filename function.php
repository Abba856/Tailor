<?php
/* $baseurl = "http://demo.tailor.sarutech.com";	
$dbname = "osaru_demo_tailor";
$dbhost = "localhost";
$dbuser = "osaru_tech";
$dbpass = "Sr123Th24"; */


$baseurl = "http://localhost/tailor/";	
$dbname = "tailor";
$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";


error_reporting(E_ALL);
function connectdb()
{
    global $dbname, $dbuser, $dbhost, $dbpass;
    // Use PDO instead of deprecated mysql functions
    try {
        $conms = new PDO("mysql:host=$dbhost;dbname=$dbname;charset=utf8", $dbuser, $dbpass);
        $conms->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conms;
    } catch(PDOException $e) {
        return false;
    }
}



function dbconnect()
{
	global $pdo;

	try {
		$pdo = new PDO('mysql:host='.$GLOBALS['dbhost'].';dbname='.$GLOBALS['dbname'].';charset=utf8', $GLOBALS['dbuser'], $GLOBALS['dbpass']);
		$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	} catch (PDOException $e) {
		die('MySQL connection fail! ' . $e->getMessage());
	}
}


function insert_new_user($username, $password)
{
	# checking username is already taken
	if (username_exists($username))
		return false;

	# insert new user info with secure password hashing
	global $pdo;
	$stmt = $pdo->prepare('
		INSERT INTO users
		(username, password)
		values (:username, :password)');

	$stmt->execute( array(':username' => $username, ':password' => password_hash($password, PASSWORD_DEFAULT)) );

	if ($pdo->lastInsertId())
		return true;
	else
		return false;
}

function username_exists($username)
{
	global $pdo;
	
	$stmt = $pdo->prepare('
		SELECT id
		FROM users
		WHERE username = :username
		LIMIT 1');

	$stmt->execute( array('username' => $username) );
	return $stmt->fetchColumn();
}

function attempt($username, $password)
{
	global $pdo;
	
	// First get the user data
	$stmt = $pdo->prepare('
		SELECT id, username, password
		FROM users
		WHERE username = :username
		LIMIT 1');

	$stmt->execute(array(':username' => $username));
	
	if ($data = $stmt->fetch( PDO::FETCH_OBJ )) {
		// Check if password is bcrypt hash (new format) or MD5 hash (old format)
		if (password_verify($password, $data->password)) {
			# set session
			$_SESSION['username'] = $data->username;
			return true;
		} elseif (md5($password) === $data->password) {
			// For backward compatibility with old MD5 hashes
			// Update to bcrypt hash for better security
			$updateStmt = $pdo->prepare('UPDATE users SET password = :newPassword WHERE id = :id');
			$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
			$updateStmt->execute(array(':newPassword' => $hashedPassword, ':id' => $data->id));
			
			# set session
			$_SESSION['username'] = $data->username;
			return true;
		}
	}
	
	return false;
}

function is_user()
{
	if (isset($_SESSION['username']))
		return true;
}

function redirect($url)
{
	header('Location: ' .$url);
	exit;
}

function valid_username($str){
	return preg_match('/^[a-z0-9_-]{3,16}$/', $str);
}

function valid_password($str){
	return preg_match('/^[a-z0-9_-]{6,18}$/', $str);
}





?>