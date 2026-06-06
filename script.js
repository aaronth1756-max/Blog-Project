document.addEventListener("DOMContentLoaded",()=>loadposts(1));
document.getElementById("searchbtn").addEventListener("click",searchposts);
let currentpage=1;
let totalpages=1;
function loadposts(page=1){
    currentpage=page;
    const postcontain=document.getElementById("postcontainer");
    postcontain.innerHTML="<h2>Loading....</h2>";
    fetch(`get_posts.php?page=${page}`)
    .then(response=>response.json())
    .then(data=>{
        totalpages=data.totalpages;
        postcontain.innerHTML="";
        if(data.posts.length===0){
            postcontain.innerHTML="<h2>No Posts Yet</h2>";
            return;
        }
        data.posts.forEach(post=>{
            postcontain.innerHTML+=`
            <div class="postcard">
            <h2>${post.title}</h2>
            <p>${post.summary}</p>
            <small>Published at: ${post.created_at}</small>
            <br><br>
            <a href="post.php?id=${post.id}">
            <button>Read More</button>
            </a>
            </div>
            `;
        });
        renderpagination();
    })
    .catch(error=>{
        alert("Network Error");
    });
    
}

function searchposts(){
    const search=document.getElementById("searchinput").value;
    if(search.trim()===""){
        loadposts();
        return;
    }
    fetch(`search_posts.php?search=${search}`)
    .then(response=>response.json())
    .then(posts=>{
        const postcontain=document.getElementById("postcontainer");
        postcontain.innerHTML="";
        if(posts.length===0){
            postcontain.innerHTML="<h2>Searched item not available</h2>";
            return;
        }
        posts.forEach(post=>{
            
            postcontain.innerHTML+=`
            <div class="postcard">
            <h2>${post.title}</h2>
            <p>${post.summary}</p>
            <small>Published at: ${post.created_at}</small>
            <br><br>
            <a href="post.php?id=${post.id}">
            <button>Read More</button>
            </a>
            </div>
            `;
        });
    })
    .catch(error=>{
        alert("Network Error");
    });
}
function renderpagination(){
    const pagescontain=document.getElementById("pages");
    pagescontain.innerHTML="";
    pagescontain.innerHTML+=`
    <button onclick='previous(${currentpage})'>Previous</button>
    `;
    for(let i=1;i<=totalpages;i++){
        pagescontain.innerHTML+=`
        <button class='${i==currentpage ? "activepage": ""}' onclick='loadposts(${i})'>${i}</button>
        `;
    }
    pagescontain.innerHTML+=`
    <button onclick='forward(${currentpage})'>Forward</button>
    `;
}
function previous(currentpage){
    if(currentpage>1){
        loadposts(currentpage-1);
    }
}
function forward(currentpage){
    if(currentpage<totalpages){
        loadposts(currentpage+1);
    }
}