<?php
session_start(); 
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
    <title>page06C</title>
    <link rel="stylesheet" href="myCSS.css">    
  </head>
  <body>
   <!-- HEADER START  -->
   <header class="header">
    <img class="logo-BPS" src="Gambar/BPSLogo.png.png" alt="Logo Web">
    <div class="judulweb">BPS PROVINSI JAWA TENGAH</div>
    <nav class="menu">
      <a href="#">Home</a>
      <a href="Page09A.php">Daftar Publikasi</a>
      <a href="page09C.php">Tambah Publikasi</a>
      <a href="page06E.php">Galeri Kegiatan</a>
      <a href="page10B.php">Logout</a>
    </nav>
  </header>   
<!-- HEADER END -->

    <!-- MAIN START  -->
    <main>
      <!-- KONTEN FORM START -->
      <div class="utama content-form">
        <h1 class="judul-form">Formulir Ubah Data Publikasi </h1>          

        <!-- Pesan Error START-->
        <div id="kotak-pesan">
          <p id="pesanError"></p>
        </div> 
        <!-- Pesan Error END -->

        <form class="my-form" action="page09E_action.php" method="post" name="formEditPublikasi" onsubmit="return validate06D()" enctype="multipart/form-data">
          <div class="flex-container">
              <div class="form-group">
                  <label for="nomorEdit">Nomor : </label>
                  <input type="text" id="nomorEdit" name="nomor" value="<?= $_GET['no'];?>"readonly >
              </div>
              <div class="form-group">
                  <label for="judul">Judul : </label>
                  <input type="text" id="judul" name="judul" value="<?= $_GET['judul'];?>">
              </div>
              <div class="form-group">
                  <label for="tanggal">Tanggal Rilis : </label>
                  <input type="date" id="tanggal" name="tanggal" value="<?= $_GET['tanggal'];?>">
              </div>
              <div class="form-group2">
                  <label for="sampul_lama">Sampul Lama:</label>
                  <img id="sampul_lama" src="Gambar/<?= $_GET['sampul']; ?>" alt= "No Image" width="70px">                 
                  <input type="hidden" name="sampul_lama" value="<?= $_GET['sampul']; ?>">
              </div>
              <div class="form-group">
                  <label for="sampul_baru" >Sampul Baru:</label>
                  <input type="file" id="sampul_baru" name="sampul_baru" > 
              </div>
              <button class="submit" type="submit">Ubah Data</button>
          </div>
        </form>
      </div>  
      <!-- KONTENT FORM END  -->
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


    <!-- Script JS -->
    <script src="js/validasiForm.js"></script>
  </body>
</html>
