document.addEventListener("DOMContentLoaded",loadeditpost);
function loadeditpost(){
    const param=new URLSearchParams(window.location.search);
    const id=param.get("id");
    const editcontainer=document.getElementById("editcontainer");
    editcontainer.innerHTML="";
    fetch(`get_single_post.php?id=${id}`)
    .then(response=>response.json())
    .then(post=>{
        editcontainer.innerHTML=`
        <div class="editcontain">
        <h1>Edit Post</h1>
        <input type="text" id ="title" value="${post.title}">
        <textarea id="summary">${post.summary}</textarea>
        <textarea id="content">${post.content}</textarea>
        <button id= "updatebtnpost" onclick="updatepost(${post.id})">Update Post</button>
        <div>
        `;
    })
    .catch(error=>{
        alert("Network Error");
    });
}

function updatepost(id){
    const title=document.getElementById("title").value;
    const summary=document.getElementById("summary").value;
    const content=document.getElementById("content").value;
    if(title.trim()===""||summary.trim()===""||content.trim()===""){
        alert("Please fill all fields");
        return;
    }
    const formdata=new FormData();
    formdata.append("id",id);
    formdata.append("title",title);
    formdata.append("summary",summary);
    formdata.append("content",content);
    fetch("editpost.php",{
        method:"POST",
        body:formdata
    })
    .then(response=>response.json())
    .then(data=>{
        if(data.success){
            alert("Post is updated successfully");
            window.location.href=`post.php?id=${id}`;
        }
        else{
            alert(data.message);
        }
    })
    .catch(error=>{
        alert("Network Error");
    });
}