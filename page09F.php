<?php 
    include 'dbconn.php'; 
    
    try {         

        $no =$_GET['no']; 

        $sql = "DELETE FROM publikasi WHERE no = :nomor";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':nomor' => $no]);

        $namaFile = $_GET['sampul'];

        //hapus gambar
        unlink('Gambar/'. $namaFile);
              
        // Redirect dengan JavaScript
        echo "
            <script> 
                alert('Data Berhasil Dihapus'); 
                window.location.href = 'page09A.php';
            </script> 
        "; 
                
        $pdo = NULL; 

    } catch (PDOException $e) { 
        exit("PDO Error: " . $e->getMessage() . "<br>"); 
    }
?> 
