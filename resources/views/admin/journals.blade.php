@php
use Illuminate\Support\Str;
@endphp

@extends('layouts.admin')

@section('content')

<style>

.search-box{

width:100%;
padding:12px;

border-radius:12px;
border:1px solid #ddd;

margin-bottom:20px;

}

.journal-card{

background:white;

padding:20px;

border-radius:20px;

margin-bottom:20px;

box-shadow:
0 10px 20px rgba(0,0,0,.08);

border-left:6px solid #8b5e3c;

background-image:
repeating-linear-gradient(
white,
white 29px,
#dbeafe 30px
);

transition:.25s;

cursor:pointer;

}

.journal-card:hover{

transform:translateY(-3px);

}

.delete-btn{

padding:10px 15px;

background:#dc2626;
color:white;

border:none;

border-radius:10px;

cursor:pointer;

margin-top:10px;

}

.delete-btn:hover{

opacity:.9;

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

</style>


<h1>

 Journal Management

</h1>


<input
type="text"
id="searchInput"
class="search-box"
placeholder="Search journals..."
onkeyup="searchJournal()">


@foreach($journals as $journal)

<div
class="journal-card searchable">

<h2>

{{ $journal->title }}

</h2>

<p>

<strong>User:</strong>

{{ $journal->user->name }}

</p>

<p class="content">

{{ Str::limit($journal->content,120) }}

</p>

<p
class="full-content"
style="display:none;">

{{ $journal->content }}

</p>

<small>

{{ $journal->created_at->format('M d, Y h:i A') }}

</small>

<br>

<button
class="delete-btn"
onclick="openDeleteModal(
{{ $journal->id }}
)">

Delete

</button>

</div>

@endforeach



<div
id="deleteModal"
style="
display:none;
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,.5);
justify-content:center;
align-items:center;">

<div
style="
background:white;
padding:25px;
border-radius:20px;
width:400px;">

<h2>

Delete Journal?

</h2>

<p>

This cannot be undone.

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
type="submit"
class="delete-btn"
style="flex:1;">

Delete

</button>

<button
type="button"
onclick="closeDeleteModal()"
style="
flex:1;
background:#6b7280;
color:white;
border:none;
border-radius:10px;">

Cancel

</button>

</div>

</form>

</div>

</div>


<div id="toast"></div>


<script>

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
.action=
'/admin/journals/'+id;

}

function closeDeleteModal(){

document
.getElementById(
'deleteModal'
)
.style.display='none';

}


/* EXPAND JOURNAL */

document
.querySelectorAll(
'.journal-card'
)
.forEach(card=>{

card.addEventListener(
'click',
function(e){

if(
e.target.tagName
===
'BUTTON'
)return;

let shortText=
this.querySelector(
'.content'
);

let fullText=
this.querySelector(
'.full-content'
);

if(
fullText.style.display
===
'none'
){

fullText.style.display=
'block';

shortText.style.display=
'none';

}else{

fullText.style.display=
'none';

shortText.style.display=
'block';

}

});

});


/* TOAST */

function showToast(
message
){

let toast=
document
.getElementById(
'toast'
);

toast.innerHTML=
message;

toast.className=
"show toast-success";

setTimeout(()=>{

toast.className="";

},3000);

}

</script>


@if(session('success'))

<script>

document.addEventListener(
'DOMContentLoaded',
function(){

showToast(
@json(session('success'))
);

});

</script>

@endif


@endsection