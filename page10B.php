<?php
session_start(); 

   //Ketika go-back di klik tidak kembali 
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }

$_SESSION=[]; 
session_destroy(); 
session_unset(); 
setcookie('login','',time()-3600); 
header("Location:page10A.php"); 
exit; 
?>
