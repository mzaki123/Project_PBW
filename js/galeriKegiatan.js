const galeriThumbnail = document.querySelector(".galeri-thumbnail"); 
const view = document.querySelector(".view"); 

galeriThumbnail.addEventListener('click', function(e){
    if(e.target.className == 'thumb'){
        view.src = e.target.src; 
    }
}); 