<?php 
    include 'dbconn.php'; 
    
    try { 
        
        $nomor = $_POST['nomor']; 
        $judul = $_POST['judul']; 
        $tanggal = $_POST['tanggal'];     
        $namaFile = $_POST['sampul_lama']; 
                        
        if (isset($_FILES['sampul_baru']) && $_FILES['sampul_baru']['error']=== 0){
            $namaFile = $_FILES['sampul_baru']['name'];
            $lokasiSementara = $_FILES['sampul_baru']['tmp_name'];
            $dirUpload = "Gambar/";
            move_uploaded_file($lokasiSementara, $dirUpload.$namaFile);
                        
        }

        $sql = "UPDATE `publikasi` 
            SET `judul` = :judul, 
                `tanggal` = :tanggal, 
                `sampul` = :sampul 
            WHERE `no` = :nomor";
            
            // Siapkan query
            $stmt = $pdo->prepare($sql);

            // Eksekusi 
            $stmt->execute([
                ':nomor' => $nomor,
                ':judul' => $judul,
                ':tanggal' => $tanggal,
                ':sampul'=>$namaFile
            ]);
                 
        // Redirect dengan JavaScript
        echo "
            <script> 
                alert('Data Berhasil Diedit'); 
                window.location.href = 'page09A.php';
            </script> 
        "; 
                
        $pdo = NULL; 

    } catch (PDOException $e) { 
        exit("PDO Error: " . $e->getMessage() . "<br>"); 
    }
?> 
