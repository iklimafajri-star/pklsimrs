let formToSubmit=null;
document.querySelectorAll('.form-hapus').forEach(form=>{
    form.addEventListener('submit',function(e){
        e.preventDefault();
        formToSubmit=this;
        document.getElementById('modalHapus').style.display='flex';
    });
});
document.getElementById('batalHapus').onclick=()=>{
    document.getElementById('modalHapus').style.display='none';
};
document.getElementById('konfirmasiHapus').onclick=()=>{
    formToSubmit.submit();
};
