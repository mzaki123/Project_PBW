<?php 
session_start(); 
 
include 'dbconn.php'; 

// ========== REGISTER ==========
if(isset($_POST["register"])){

    function registrasi($data){        
        global $pdo; 
        try{
            $username = strtolower(stripslashes($data["username"]));         
            $password = $data["password"]; 
            $password2 = $data["password2"]; 

            // Cek username 
            $sql = "SELECT username FROM user
                    WHERE username = :username";    
            $stmt = $pdo->prepare($sql);                                
            $stmt->execute([':username' => $username]);              
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if($rows){
                $_SESSION['error-samename'] = "Nama sudah digunakan !";
                $_SESSION['showRegister'] = true;
                echo"<script>                    
                    window.location.href = 'page10A.php';
                </script>";                
                return false; 
            }

            // Konfirmasi password
            if($password !== $password2){
                $_SESSION['error-confirm'] = "paswword dan Konfirmasi password berbeda"; 
                $_SESSION['showRegister'] = true;
                echo"<script>                    
                    window.location.href = 'page10A.php';
                </script>";                
                return false; 
            }

            // Enkripsi password
            $password = password_hash($password, PASSWORD_DEFAULT); 

            // tambah ke database 
            $sql = "INSERT INTO `user` (`username`, `password`) 
                    VALUES (:username, :password)"; 
            
            // Siapkan query
            $stmt = $pdo->prepare($sql);

            // Eksekusi 
            $stmt->execute([            
                ':username' => $username,
                ':password' => $password,            
            ]); 

            return $stmt->rowCount();
            
        }catch (PDOException $e) { 
            exit("PDO Error: " . $e->getMessage() . "<br>"); 
        }   
        $pdo = null;   
    }    

    if(registrasi($_POST) > 0){
        echo"<script>
                alert('USER BARU BERHASIL BERGABUNG ');
                window.location.href = 'page10A.php';
            </script>";        
    }
}


// ========== LOGIN ==========
if(isset($_POST['login'])){    
    try{ 
    //ambil username dan password dari form login 
    $username=$_POST["username"];
    $password=$_POST["password"] ; 

    $sql = "SELECT * FROM user WHERE username = :username"; 
    
    // Siapkan query
    $stmt = $pdo->prepare($sql);    

    // Eksekusi 
    $stmt->execute([':username' => $username]); 

    if($stmt->rowCount() === 1){
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if(password_verify($password,$row["password"])){
                $_SESSION["login"] = true; 
                
                // Cek remember me 
                if(isset($_POST['remember'])){
                    setcookie('login','true',time() + 120);                    
                }
                
                header("Location:page09A.php");                
                exit; 
            }else{
                $_SESSION['error-salah'] = "Username/paswword anda salah"; 
                header("Location:page10A.php");                
            }
    }else{
        $_SESSION['error-nfound'] = "Username/password tidak ditemuakan"; 
        header("Location:page10A.php");                
    }
            
    }catch(PDOException $e){ 
        echo "Koneksi gagal:".$e->getMessage(); 
    }   
    $pdo = null;  
}    
?>