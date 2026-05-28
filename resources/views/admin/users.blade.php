@extends('layouts.admin')

@section('content')

<style>

.card{

background:white;

padding:25px;

border-radius:20px;

box-shadow:
0 10px 25px rgba(
0,
0,
0,
0.1
);

}

.top-bar{

display:flex;

justify-content:
space-between;

align-items:center;

margin-bottom:20px;

}

.add-btn{

padding:10px 15px;

background:#8b5e3c;

color:white;

border:none;

border-radius:10px;

cursor:pointer;

}

table{

width:100%;

border-collapse:collapse;

}

th{

background:#f5f5f5;

padding:15px;

text-align:left;

}

td{

padding:15px;

border-bottom:
1px solid #eee;

}

.action-buttons{

display:flex;

gap:10px;

}

.edit-btn{

padding:8px 12px;

background:#3490dc;

color:white;

border:none;

border-radius:8px;

cursor:pointer;

}

.delete-btn{

padding:8px 12px;

background:#e3342f;

color:white;

border:none;

border-radius:8px;

cursor:pointer;

}

.modal{

display:none;

position:fixed;

top:0;
left:0;

width:100%;
height:100%;

background:rgba(0,0,0,.5);

justify-content:center;
align-items:center;

z-index:999;

}

.modal-content{

background:white;

padding:25px;

border-radius:20px;

width:400px;

}

.modal-content input,
.modal-content select{

width:100%;

padding:12px;

margin-bottom:15px;

border-radius:10px;

border:1px solid #ddd;

box-sizing:border-box;

}

.save-btn{

width:100%;

padding:12px;

background:#8b5e3c;

color:white;

border:none;

border-radius:10px;

cursor:pointer;

}

.close-btn{

margin-top:10px;

width:100%;

padding:10px;

border:none;

border-radius:10px;

cursor:pointer;

}

.status-active{

color:green;
font-weight:bold;

}

.status-inactive{

color:red;
font-weight:bold;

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

</style>



<div class="card">

<div class="top-bar">

<h1>

 Users

</h1>

<button
class="add-btn"
onclick="
document.getElementById(
'addModal'
).style.display='flex'
">

+ Add User

</button>

</div>


<table>

<tr>

<th>Name</th>
<th>Email</th>
<th>Status</th>
<th>Role</th>
<th>Actions</th>

</tr>

@foreach($users as $user)

<tr>

<td>

{{ $user->name }}

</td>

<td>

{{ $user->email }}

</td>

<td>

<span class="
{{ $user->status == 'inactive'
? 'status-inactive'
: 'status-active'
}}
">

{{ ucfirst($user->status ?? 'active') }}

</span>

<td>

<span style="
padding:5px 10px;
border-radius:8px;
color:white;
background:
{{ $user->role=='admin'
? '#442b07'
: '#f0a554'
}};
">

{{ ucfirst($user->role) }}

</span>

</td>

</td>

<td>

<div class="action-buttons">

<button
class="edit-btn"
onclick='editUser(@json($user))'
>

Edit

</button>


<button
onclick="openDeleteModal(
{{ $user->id }}
)"
style="
padding:5px 10px;
background:#e3342f;
color:white;
border:none;
border-radius:6px;">

Delete

</button>

</div>

</td>

</tr>

@endforeach

</table>

</div>



<!-- ADD MODAL -->

<div
id="addModal"
class="modal">

<div class="modal-content">

<h2>

Add User

</h2>

<form
method="POST"
action="/admin/users">

@csrf

<input
type="text"
name="name"
placeholder="Name"
required>

<input
type="email"
name="email"
placeholder="Email"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<select name="status">

<option value="active">

Active

</option>

<option value="inactive">

Inactive

</option>

</select>

<select name="role">

<option value="user">

User

</option>

<option value="admin">

Admin

</option>

</select>

<button
type="submit"
class="save-btn"
>

Save User

</button>



</form>

<button
class="close-btn"
onclick="
document.getElementById(
'addModal'
).style.display='none'
">

Close

</button>

</div>

</div>



<!-- EDIT MODAL -->

<div
id="editModal"
class="modal">

<div class="modal-content">

<h2>

Edit User

</h2>

<form
id="editForm"
method="POST">

@csrf
@method('PUT')

<input
type="text"
name="name"
id="editName"
required>

<input
type="email"
name="email"
id="editEmail"
required>

<select
name="status"
id="editStatus">

<option value="active">

Active

</option>

<option value="inactive">

Inactive

</option>

</select>

<select
name="role"
id="editRole">

<option value="user">

User

</option>

<option value="admin">

Admin

</option>

</select>

<button
type="submit"
class="save-btn"
>

Update User

</button>

</form>

<button
class="close-btn"
onclick="
document.getElementById(
'editModal'
).style.display='none'
">

Close

</button>

</div>

</div>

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
border-radius:15px;
width:400px;">

<h2>

Delete User?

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
type="submit"
style="
flex:1;
padding:10px;
background:#dc2626;
color:white;
border:none;
border-radius:8px;">

Delete

</button>

<button
type="button"
onclick="closeDeleteModal()"
style="
flex:1;
padding:10px;
background:#6b7280;
color:white;
border:none;
border-radius:8px;">

Cancel

</button>

</div>

</form>

</div>

</div>

<div id="toast"></div>

<script>

function editUser(user){

document
.getElementById(
'editModal'
)
.style.display='flex';

document
.getElementById(
'editName'
)
.value=user.name;

document
.getElementById(
'editEmail'
)
.value=user.email;

document
.getElementById(
'editStatus'
)
.value=user.status
?? 'active';

document
.getElementById(
'editForm'
)
.action=
"/admin/users/"
+user.id;

document
.getElementById(
'editRole'
)
.value=user.role
?? 'user';
}


window.onclick=function(e){

if(
e.target.classList.contains(
'modal'
)
){

e.target.style.display='none';

}

}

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
'/admin/users/'+id;

}

function closeDeleteModal(){

document
.getElementById(
'deleteModal'
)
.style.display='none';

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