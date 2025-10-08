<?php 
    include 'dbconn.php'; 
    
    try { 
        // Ambil data dari form
        $nomor = $_POST['nomor']; 
        $judul = $_POST['judul']; 
        $tanggal = $_POST['tanggal'];     

        $namaFile = '';
        // ambil data file
        $namaFile = $_FILES['sampul']['name'];
        $lokasiSementara = $_FILES['sampul']['tmp_name'];
        // tentukan lokasi file akan dipindahkan
        $dirUpload = "Gambar/";
        move_uploaded_file($lokasiSementara, $dirUpload.$namaFile);

        
        $sql = "INSERT INTO `publikasi` (`no`, `judul`, `tanggal`, `sampul`) 
                VALUES (:nomor, :judul, :tanggal, :sampul)"; 
        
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
                alert('Data Berhasil Ditambahkan'); 
                window.location.href = 'page09A.php';
            </script> 
        "; 
                
        $pdo = NULL; 

    } catch (PDOException $e) { 
        exit("PDO Error: " . $e->getMessage() . "<br>"); 
    }
?> 
