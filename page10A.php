<?php
session_start(); 
// Cek cookie 
if(isset($_COOKIE['login'])){
    if($_COOKIE['login']=='true'){
        $_SESSION['login']=true; 
    }
}
// cek ada login gk 
if(isset($_SESSION["login"])){
  header("Location:page09A.php");
  exit; 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="css/logincss.css">
    <title>Document</title>
</head>
<body>
    <div id="kotak-utama">
        <div class="form-header">
            <div class="form-logo">
                <img src="Gambar/BPSLogo.png.png" alt="" class="logo">                                
            </div>
            <div class="form-judul">
                <h1 id="loginJudul">Login BPS Jateng</h1>                
                <h1 id="regisJudul">Daftar Website</h1>                
            </div>            
        </div>        
        <!-- ========== LOGIN ========== -->
        <form action="page10A_action.php" method="post" class="login-form"> 
            <!-- Login name  -->
                <div class="input-form">
                    <input type="text" name="username" class="tempat-input" required autocomplete="off">                
                    <label class="input-label">Username:</label>
                    <i class='bx bx-user icon'></i>
                </div>                                             
                <!-- CEK ERROR USERNAME DAN PW -->                   
                <?php 
                    if(isset($_SESSION['error-nfound'])){                
                        echo "<span class='error'>{$_SESSION['error-nfound']}</span>";                    
                    }
                    if(isset($_SESSION['error-salah'])){                
                        echo "<span class='error'>{$_SESSION['error-salah']}</span><br><br>";                        
                    }
                ?>
            <!-- Login PW -->           
                <div class="input-form">
                    <input type="password" name="password" class="tempat-input" required autocomplete="off">
                    <label class="input-label">Password:</label>
                    <i class='bx bx-lock-alt icon'></i>
                </div>                                                     
                <!-- CEK ERROR USERNAME DAN PW -->                    
                <?php 
                    if(isset($_SESSION['error-nfound'])){                
                        echo "<span class='error'>{$_SESSION['error-nfound']}</span><br><br>";
                        unset($_SESSION['error-nfound']);
                    }
                ?>
                <?php 
                    if(isset($_SESSION['error-salah'])){                
                        echo "<span class='error'>{$_SESSION['error-salah']}</span><br><br>";
                        unset($_SESSION['error-salah']);
                    }
                ?>                
            <!-- Login Remember me -->
                <div class="remember-form">
                    <div class="col1">
                        <input type="checkbox" name="remember" class="remember">                    
                        <label>Remember me </label>
                    </div>                    
                    <div class="col2"></div>                    
                </div>              
            <!-- Login Button -->
                <div class="input-form">
                    <button type="submit" name="login" class="btnsub" id="loginbtn">Login <i class='bx bx-log-in'></i></button>
                </div> 
            <!-- Mengubah ke register -->
                <div class="switch-form" >
                    <span>Belum punya akun ? <a href="#" onclick="registerFunction()" >Register</a></span>
                </div>                    
        </form> 

        <!-- ========== REGISTRATION ========= -->        
        <form action="page10A_action.php" method="post" class="register-form"> 
            <!-- Regis name -->
                <div class="input-form">
                    <input type="text" name="username" class="tempat-input" required autocomplete="off">
                    <label class="input-label">Username :</label>
                    <i class='bx bx-user icon'></i>
                </div>                           
                <!-- CEK ERROR APAKAH ADA NAMA YANG SAMA  -->                    
                <?php 
                    if(isset($_SESSION['error-samename'])){                
                        echo "<span class='error'>{$_SESSION['error-samename']}</span>";
                        unset($_SESSION['error-samename']);
                    }
                ?>                                         
            <!-- Regis PW -->
                <div class="input-form">
                    <input type="password" name="password" class="tempat-input" required autocomplete="off">
                    <label class="input-label">Password :</label>
                    <i class='bx bx-lock-alt icon'></i>
                </div>                                    
            <!-- Regis KONFIRMASI PASSWORD -->                
                <div class="input-form">
                    <input type="password" name="password2" class="tempat-input" required autocomplete="off">
                    <label class="input-label">Konfirmasi Password :</label>
                    <i class='bx bxs-lock-alt icon' ></i>
                </div>                                    
                <!-- CEK ERROR APAKAH PASSWORD DAN KONFIRMASI PASSWORD SAMA  -->                
                <?php 
                    if(isset($_SESSION['error-confirm'])){                
                        echo "<span class='error'>{$_SESSION['error-confirm']}</span>";
                        unset($_SESSION['error-confirm']);                        
                    }
                ?>
            <!-- Regis Button -->
                <div class="input-form">
                    <button type="submit" name="register" class="btnsub" id="regisbtn">Register! <i class='bx bx-door-open'></i></button>
                </div>  
            <!-- Mengubah ke login -->                              
                <div class="switch-form" >
                    <span>Sudah punya akun ? <a href="#" onclick="loginFunction()">Login</a></span>
                </div>                     
        </form>    
    </div>  
    
    <!-- JS -->
    <script src="js/loginjs.js"></script>
    
    <!-- Langsung ke register  -->
    <script>
        window.onload = function () {
            <?php if (isset($_SESSION['showRegister'])): ?>                
                    registerFunction();                
            <?php unset($_SESSION['showRegister']); endif; ?>
        };
    </script>    
</body>
</html>
