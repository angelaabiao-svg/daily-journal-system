@extends('layouts.app')

@section('content')

<style>

body{

background:
linear-gradient(
135deg,
#fdf6ec,
#dbeafe
);

}

.profile-card{

max-width:700px;

margin:auto;

margin-top:40px;

background:white;

padding:35px;

border-radius:25px;

box-shadow:
0 10px 30px rgba(0,0,0,.1);

background-image:
repeating-linear-gradient(
white,
white 29px,
#dbeafe 30px
);

}

.profile-card h1{

text-align:center;

margin-bottom:25px;

color:#8b5e3c;

}

.profile-image{

width:150px;
height:150px;

border-radius:50%;

object-fit:cover;

display:block;

margin:auto;

margin-bottom:20px;

border:5px solid #8b5e3c;

}

label{

font-weight:bold;

display:block;

margin-bottom:8px;

margin-top:15px;

}

input{

width:100%;

padding:12px;

border-radius:10px;

border:1px solid #ddd;

margin-bottom:15px;

}


.button-group{

display:flex;
gap:10px;
margin-top:20px;

}

.save-btn{

flex:1;

padding:14px;

background:#8b5e3c;

color:white;

border:none;

border-radius:12px;

cursor:pointer;

font-size:16px;

transition:.3s;

}

.save-btn:hover{

transform:translateY(-3px);

opacity:.9;

}


.back-btn{

flex:1;

padding:14px;

background:#2563eb;

color:white;

border:none;

border-radius:12px;

cursor:pointer;

font-size:16px;

text-decoration:none;

text-align:center;

transition:.3s;

}

.back-btn:hover{

transform:translateY(-3px);

opacity:.9;

}

</style>

<div class="profile-card">

<h1>

My Profile

</h1>

<img
class="profile-image"

src="{{ Auth::user()->profile_image 
? asset('uploads/'.Auth::user()->profile_image) 
: asset('default-user.png') }}">
<form
method="POST"
action="/profile/update"
enctype="multipart/form-data">

@csrf

<label>

Profile Picture

</label>

<input
type="file"
name="profile_image">

<label>

Name

</label>

<input
name="name"
value="{{Auth::user()->name}}">

<label>

Email

</label>

<input
name="email"
value="{{Auth::user()->email}}">

<div class="button-group">


<button
class="save-btn">

Update Profile

</button>

<a
href="/dashboard"
class="back-btn">

Back

</a>

</div>

</form>

</div>

@endsection