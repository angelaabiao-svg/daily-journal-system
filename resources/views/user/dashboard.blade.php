@php
use Illuminate\Support\Str;
@endphp
@extends('layouts.app')

@section('content')

<style>

.container{
max-width:1100px;
margin:auto;
padding:30px;
}

.card{

background:white;

padding:25px;

border-radius:20px;

margin-bottom:25px;

box-shadow:
0 10px 25px rgba(0,0,0,.12);

background-image:
repeating-linear-gradient(
white,
white 29px,
#dbeafe 30px
);

}

.header{
font-size:30px;
font-weight:bold;
margin-bottom:10px;
}

.search-container{

display:flex;
gap:15px;
align-items:center;

}

.search-container input{

flex:1;
padding:12px;

border-radius:10px;
border:1px solid #ddd;
}

.add-btn{

width:100%;
padding:15px;

background:#8b5e3c;
color:white;

border:none;
border-radius:12px;

font-size:16px;
cursor:pointer;
}

.add-btn:hover{

opacity:.9;
}

.journal-card{

padding:20px;
margin-top:15px;

border-radius:15px;

background:#fffef7;

border-left:6px solid #8b5e3c;

box-shadow:
0 5px 15px rgba(0,0,0,.08);

}

.action-buttons{

display:flex;
gap:10px;
margin-top:10px;
}

.edit-btn{

background:#2563eb;
color:white;

border:none;
padding:10px;

border-radius:8px;
}

.delete-btn{

background:#dc2626;
color:white;

border:none;
padding:10px;

border-radius:8px;
}

.modal{

display:none;

position:fixed;

top:0;
left:0;

width:100%;
height:100%;

background:rgba(0,0,0,.6);

justify-content:center;
align-items:center;
}

.modal-content{

background:white;

width:500px;
padding:25px;

border-radius:20px;
}

.modal-content input,
.modal-content textarea{

width:100%;

padding:12px;

margin-bottom:15px;

border-radius:10px;
border:1px solid #ddd;
}

#toast{

visibility:hidden;

min-width:250px;

padding:15px;

position:fixed;

top:20px;
right:20px;

border-radius:10px;

color:white;

z-index:99999;

font-weight:bold;

}

#toast.show{

visibility:visible;

animation:
fadeInOut 3s;
}

.toast-success{

background:#16a34a;
}

.toast-error{

background:#dc2626;
}

@keyframes fadeInOut{

0%{
opacity:0;
transform:translateY(20px);
}

10%{
opacity:1;
transform:translateY(0);
}

90%{
opacity:1;
}

100%{
opacity:0;
transform:translateY(20px);
}

}

.emoji-toolbar{
display:flex;
gap:10px;
margin-bottom:10px;
flex-wrap:wrap;
}

.emoji-toolbar button{
font-size:24px;
padding:8px 10px;
border:none;
border-radius:10px;
cursor:pointer;
background:#f5f5f5;
transition:.2s;
}

.emoji-toolbar button:hover{
transform:scale(1.15);
background:#eee;
}

</style>


<div class="container">

<div class="card">

<div class="header">
📓 My Journal
</div>

<h3>Welcome, {{ Auth::user()->name }}</h3>

</div>


<div class="card">

<h3>
🔍 Search Journal
</h3>

<div class="search-container">

<input
id="searchInput"
placeholder="Search journal..."
onkeyup="searchJournal()">



</div>

</div>



<div class="card">

<button
class="add-btn"
onclick="openAddModal()">

➕ Add Journal

</button>

</div>



<div class="card">

<h3>
📚 Previous Journals
</h3>

@foreach($journals as $journal)

<div
class="journal-card searchable"
data-date="{{ $journal->created_at->format('Y-m-d') }}">

<h3>

{{ $journal->title }}

</h3>

<p class="preview">

{{ Str::words($journal->content,15,'...') }}

</p>

<p
class="full-content"
style="display:none;">

{{ $journal->content }}

</p>


<button
class="edit-btn"
style="margin-top:10px;"
onclick="toggleContent(this)">

Read More

</button>

<small>

{{ $journal->created_at->format('M d,Y h:i A') }}

</small>

<div class="action-buttons">

<button
class="edit-btn"
onclick="openEditModal(
'{{$journal->id}}',
'{{$journal->title}}',
`{{$journal->content}}`
)">

Edit

</button>


<form
method="POST"
action="/journal/{{$journal->id}}">

@csrf
@method('DELETE')

<button
type="button"
class="delete-btn"
onclick="openDeleteModal(
'{{$journal->id}}'
)">

Delete

</button>

</form>

</div>

</div>

@endforeach

</div>

</div>


<!-- ADD MODAL -->

<div
id="addModal"
class="modal">

<div class="modal-content">

<h2>Add Journal</h2>

<form
method="POST"
action="/journal/store">

@csrf

<input
name="title"
placeholder="Journal title"
required>


<textarea
id="contentInput"
name="content"
placeholder="Write today's thoughts"
required></textarea>

<div class="emoji-toolbar">

<button type="button" onclick="addEmoji('😀','contentInput')">😀</button>

<button type="button" onclick="addEmoji('😂','contentInput')">😂</button>

<button type="button" onclick="addEmoji('😍','contentInput')">😍</button>

<button type="button" onclick="addEmoji('😴','contentInput')">😴</button>

<button type="button" onclick="addEmoji('😢','contentInput')">😢</button>

</div>

<div
style="
display:flex;
gap:10px;">

<button
class="add-btn"
style="flex:1;">

Save

</button>

<button
type="button"
class="edit-btn"
style="flex:1;"
onclick="closeAddModal()">

Cancel

</button>

</div>

</form>
</div>  
</div>


<!-- EDIT MODAL -->

<div
id="editModal"
class="modal">

<div class="modal-content">

<h2>Edit Journal</h2>

<form
id="editForm"
method="POST">

@csrf
@method('PUT')

<input
id="edit_title"
name="title">

<textarea
id="edit_content"
name="content"></textarea>

<div class="emoji-toolbar">

<button type="button" onclick="addEmoji('😀','edit_content')">😀</button>

<button type="button" onclick="addEmoji('😂','edit_content')">😂</button>

<button type="button" onclick="addEmoji('😍','edit_content')">😍</button>

<button type="button" onclick="addEmoji('😴','edit_content')">😴</button>

<button type="button" onclick="addEmoji('😢','edit_content')">😢</button>

</div>

<button class="add-btn">

Update

</button>

</form>

</div>

</div>

<div
id="deleteModal"
class="modal">

<div class="modal-content">

<h2>

Delete Journal?

</h2>

<p>

This action cannot be undone.

</p>

<form
id="deleteForm"
method="POST">

@csrf
@method('DELETE')

<div
style="
display:flex;
gap:10px;">

<button
class="delete-btn">

Delete

</button>

<button
type="button"
class="edit-btn"
onclick="closeDeleteModal()">

Cancel

</button>

</div>

</form>

</div>

</div>

<div id="toast"></div>


<script>

function openAddModal(){

document
.getElementById(
'addModal'
)
.style.display='flex';

}

function closeAddModal(){

document
.getElementById(
'addModal'
)
.style.display='none';

}


function openEditModal(
id,
title,
content
){

document
.getElementById(
'editModal'
)
.style.display='flex';

document
.getElementById(
'editForm'
)
.action='/journal/'+id;

document
.getElementById(
'edit_title'
)
.value=title;

document
.getElementById(
'edit_content'
)
.value=content;

}


/* DELETE */

function openDeleteModal(id){

document
.getElementById(
'deleteModal'
)
.style.display='flex';

document
.getElementById(
'deleteForm'
)
.action='/journal/'+id;

}


function closeDeleteModal(){

document
.getElementById(
'deleteModal'
)
.style.display='none';

}



/* CLICK OUTSIDE */

window.onclick=function(e){

if(
e.target.classList.contains(
'modal'
)
){

e.target.style.display='none';

}

}


/* SEARCH */

function searchJournal(){

let input=
document
.getElementById(
'searchInput'
)
.value
.toLowerCase();


let cards=
document
.querySelectorAll(
'.searchable'
);

cards.forEach(card=>{

let text=
card.innerText
.toLowerCase();

card.style.display=
text.includes(input)
?
'block'
:
'none';

});

}

/* EMOJI */

function addEmoji(emoji, targetId){

let textarea =
document.getElementById(targetId);

textarea.value += emoji;

textarea.focus();

}



/* TOAST */

function showToast(
message,
type
){

let toast=
document
.getElementById(
'toast'
);

toast.innerHTML=
message;

toast.className=
"show";

if(type==="success"){

toast.classList.add(
'toast-success'
);

}

if(type==="error"){

toast.classList.add(
'toast-error'
);

}

setTimeout(()=>{

toast.className="";

},3000);

}

function toggleContent(btn){

let card=
btn.closest('.journal-card');

let full=
card.querySelector(
'.full-content'
);

if(
full.style.display=="none"
){

full.style.display=
'block';

btn.innerHTML=
'Hide';

}else{

full.style.display=
'none';

btn.innerHTML=
'Read More';

}

}

</script>


@if(session('success'))

<script>

document.addEventListener(
'DOMContentLoaded',
function(){

showToast(
@json(session('success')),
"success"
);

});

</script>

@endif


@if(session('error'))

<script>

document.addEventListener(
'DOMContentLoaded',
function(){

showToast(
@json(session('error')),
"error"
);

});

</script>

@endif


@endsection
