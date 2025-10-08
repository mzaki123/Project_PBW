<?php 
session_start(); 
include 'dbconn.php'; 
// cek ada login gk 
if(!isset($_SESSION["login"])){
  header("Location:page10A.php");
  exit; 
}
  
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Page06A</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="myCSS.css"> 
  </head>
  <body>
   <!-- HEADER START  -->
   <header class="header">
    <img class="logo-BPS" src="Gambar/BPSLogo.png.png" alt="Logo Web">

    <div class="judulweb">BPS PROVINSI JAWA TENGAH</div>

    <nav class="menu">
      <a href="#">Home</a>
      <a class="active" href="Page09A.php">Daftar Publikasi</a>
      <a href="page09C.php">Tambah Publikasi</a>
      <a href="page06E.php">Galeri Kegiatan</a>
      <a href="page10B.php">Logout</a>
    </nav>
  </header>   
  <!-- HEADER END -->
    
    <!-- MAIN START -->
    <main>    
      <!-- KONTEN PUBLIKASI START -->
      <div class="utama content-pub">
        <h1 class="judul-pub">Daftar Publikasi BPS Provinsi Jawa Tengah</h1>

      <!-- Searching  -->
      <div class="search-form">          
        <form action="" id="pencarian">
          <input type="text" id="txt1" onkeyup="showHint(this.value)" placeholder="Cari Judul Publikasi: " autofocus autocomplete="off">
          <button type="submit" name="cari" disabled><i class='bx bx-search'></i></button>
        </form>                
      </div>
      <p>Suggestions: <div id="suggestions-box"><span id="txtHint"></span></div></p>       
      <br>      

      <!-- Publikasi  -->      
      <table class="publikasi">
        <tr>
          <th>No</th>
          <th>Judul</th>
          <th>Tanggal Rilis</th>
          <th>Sampul</th>
          <th>Edit</th>
        </tr>
        
        <!-- PHP TABEL -->
        <?php   
            $result = $pdo->query("SELECT * FROM publikasi");                     
            foreach ($result as $row) { 
              echo "<tr>"; 
              echo "<td>". $row["no"]. "</td>"; 
              echo "<td>". $row["judul"]. "</td>"; 
              echo "<td>". $row["tanggal"]. "</td>"; 
              echo "<td>
                    <img src='Gambar/" . $row["sampul"] . "' alt='' width='70px' />
                  </td>";
              echo "<td>
                  <a href='page09E.php?no=", $row["no"], "&judul=", $row["judul"],"&tanggal=",$row["tanggal"],
                  "&sampul=", $row["sampul"], "'><img src='Gambar/aset/edit.png'
                  style='width:25px;height:25px;'></a>

                  <a href='page09F.php?no=", $row["no"], "&sampul=", $row["sampul"], "'><img
                  src='Gambar/aset/hapus.png' style='width:30px;height:30px;'></a>
              </td>";
            }             
        ?> 
        
      </table>
      </div>  
      <!-- KONTEN PUBLIKASI END -->
    </main>
    <!-- MAIN END -->

    <!-- FOOTER START -->
    <footer>
      <div class="footer-jateng">
        <div class="jateng-map">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.139734663056!2d110.42212423490732!3d-6.992818396315953!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e708b5dde21b3fb%3A0xac128ebdfefd6fa0!2sBadan%20Pusat%20Statistik%20(BPS)%20Provinsi%20Jawa%20Tengah!5e0!3m2!1sid!2sid!4v1746330937395!5m2!1sid!2sid" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>                                  
        </div>
        <div class="jateng-alamat">
          <p>Badan Pusat Statistik Provinsi Jawa Tengah (BPS-Statistics Jawa Tengah Province)Jl.Pahlawan No. 6 Telp. 024 - 8412802</p>            
        </div> 
        <div class="jateng-identitas">
          <div class="jateng-akhlak">
            <img src="Gambar/logo/akhlak.png" alt="berAkhlak">          
          </div>        
          <div class="jateng-sosmed">
            <a href="https://www.facebook.com/bpsprovjateng/?locale=id_ID"><img src="Gambar/logo/facebook.png" alt="logo-fb"></a>
            <a href="https://www.instagram.com/bpsprovjateng?igsh=MWRoZzltODkwOXo5dw=="><img src="Gambar/logo/instagram.png" alt="logo-ig"></a>
            <a href="https://youtube.com/@bpsprovinsijawatengah?feature=shared"><img src="Gambar/logo/yt.png" alt="logo-yt"></a>
          </div>  
        </div>        
      </div>
        <hr/>              
        <p>Copyright © 2025 Politeknik Statistika STIS </p>
        <address>
          Created by Muhammad Imaddudin Zaki (<a href="#">222313244@stis.ac.id </a>)
        </address>
      </div>                  
    </footer>
    <!-- FOOTER END -->

    <!-- JS -->
    <script src="js/page11A_suggestion.js"></script>
  </body>
  </html>
  