const password=document.getElementById("password");
const username=document.getElementById("username");
const messagebox=document.getElementById("messagebox");
password.addEventListener("input",()=>{
    messagebox.innerHTML="";
});
username.addEventListener("input",()=>{
    messagebox.innerHTML="";
});