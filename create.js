document.getElementById("publishbtn").addEventListener("click",createposts);
function createposts(){
    const title=document.getElementById("title").value;
    const summary=document.getElementById("summary").value;
    const content=document.getElementById("content").value;
    if(title.trim()===""||summary.trim()===""||content.trim()===""){
        alert("Please fill out all fields");
        return;
    }
    const formdata=new FormData();
    formdata.append("title",title);
    formdata.append("summary",summary);
    formdata.append("content",content);
    fetch("add_post.php",{
        method:"POST",body:formdata
})
    .then(response=>response.json())
    .then(data=>{
        if(data.success){
            alert("Post published successfully");
            window.location.href="index.php";
        }
        else{
            alert(data.message);
        }
    })
    .catch(error=>{
        alert("Network Error");
    });
}