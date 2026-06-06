document.addEventListener("DOMContentLoaded",loadpost);
function loadpost(){
    const param=new URLSearchParams(window.location.search);
    const id=param.get("id");
    fetch(`get_single_post.php?id=${id}`)
    .then(response=>response.json())
    .then(post=>{
        const postcontain=document.getElementById("postcontain");
        postcontain.innerHTML="";
        postcontain.innerHTML=`
        <div class="postcard">
        <h1>${post.title}</h1>
        <small>Published:${post.created_at}</small>
        <br><br>
        <p>${post.content}</p>
        <br>
        <br>
        <div class="btnbtn">
        <a href=edit.php?id=${post.id}>
        <button>Edit Post</button>
        </a>
        ${userrole==="admin"?
            `<button onclick="deletepost(${post.id})">
        Delete Post</button>`:""
        }
        </div>
        </div>
        `;
    });
}

function deletepost(id){
    const confirmdelete=confirm("Are you sure you want to delete");
    if(!confirmdelete){
        return;
    }
    const formdata=new FormData();
    formdata.append("id",id);
    fetch("delete_post.php",{
        method:"POST",
        body:formdata
    })
    .then(response=>response.json())
    .then(data=>{
        if(data.success){
            alert("Post deleted successfully");
            window.location.href="index.php";
        }
        else{
            alert(data.message);
        }
    });
}