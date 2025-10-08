// ## FORM VALIDATION START ##
function validate06D(){
    const kotakerror = document.getElementById('kotak-pesan')
    const pesanError = document.getElementById('pesanError');     
    const nomor = document.getElementById('nomor'); 
    const judul = document.getElementById('judul'); 
    const tanggal = document.getElementById('tanggal');         
    const regexHuruf = /^[a-zA-Z0-9 :\-]+$/;    
    const regexAngka = /^[1-9]\d*$/; 
    
    let fail =""; 
    fail += validateNomor(nomor.value, regexAngka); 
    fail += validateJudul(judul.value, regexHuruf); 
    fail += validateTanggal(tanggal.value);     

    if(fail ===''){
        return true;  
    }  
    else{
        kotakerror.style.display = 'flex'; 
        kotakerror.style.alignItems = 'center'; 
        pesanError.innerText = fail; 
        return false;
    }  
}

    // validasi nomor
    function validateNomor(field, RegexAngka){
        if(field === ''){
            return "Nomor Tidak Boleh Kosong\n"; 
        }else if(isNaN(field) || !RegexAngka.test(field)){
            return "Masukan nomor dalam angka dan lebih dari nol \n"; 
        }
        else return""; 
    }

    // validasi judul
    function validateJudul(field, Regex){
        if(field === ''){
            return "Judul tidak boleh kosong\n"; 
        }else if(!Regex.test(field)){
            return "Terdapat karakter yang tidak valid pada judul\n"; 
        }
        else return""; 
    }

    // validasi tanggal 
    function validateTanggal(field){
        if(field ===''){
            return "Tanggal rilis tidak boleh kosong\n";
        }else return ""; 
    }
    
// ## FORM VALIDATION END ##