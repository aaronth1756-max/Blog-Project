const password=document.getElementById("password");
const username=document.getElementById("username");
const messagebox=document.getElementById("messagebox");
password.addEventListener("input",()=>{
    messagebox.innerHTML="";
});
username.addEventListener("input",()=>{
    messagebox.innerHTML="";
});
password.addEventListener("input",()=>validateuser());
function validateuser(){
    const passwordv=document.getElementById("password").value;
    const rule=document.getElementById("small");
    const rule1=document.getElementById("lowercase");
    const rule2=document.getElementById("uppercase");
    const rule3=document.getElementById("special");
    const rule4=document.getElementById("number");
    if(passwordv.length>=8){
        rule.textContent="✅Atleast 8 characters";
        rule.className="valid";
    }
    else{
        rule.textContent="❌Atleast 8 characters";
        rule.className="invalid";
    }
    if(/[a-z]/.test(passwordv)){
        rule1.textContent="✅Atleast one lowercase character";
        rule1.className="valid";
    }
    else{
        rule1.textContent="❌Atleast one lowercase character";
        rule1.className="invalid";
    }
    if(/[A-Z]/.test(passwordv)){
        rule2.textContent="✅Atleast one uppercase character";
        rule2.className="valid";
    }
    else{
        rule2.textContent="❌Atleast one uppercase character";
        rule2.className="invalid";
    }
    if(/[^a-zA-Z0-9]/.test(passwordv)){
        rule3.textContent="✅Atleast one special character @$./!#%^&*";
        rule3.className="valid";
    }
    else{
        rule3.textContent="❌Atleast one special character @$./!#%^&*";
        rule3.className="invalid";
    }
    if(/[0-9]/.test(passwordv)){
        rule4.textContent="✅Atleast one number";
        rule4.className="valid";
    }
    else{
        rule4.textContent="❌Atleast one number";
        rule4.className="invalid";
    }
    const validl=passwordv.length>=8;
    const validlower=/[a-z]/.test(passwordv);
    const validupper=/[A-Z]/.test(passwordv);
    const validspecial=/[^a-zA-Z0-9]/.test(passwordv);
    const validnumber=/[0-9]/.test(passwordv);
    if(validl&&validlower&&validupper&&validspecial&&validnumber){
        document.getElementById("registerbtn").disabled=false;
    }
    else{
        document.getElementById("registerbtn").disabled=true;
    }
}