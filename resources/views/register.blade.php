<!DOCTYPE html>
<html>

<head>

<title>Register</title>

<style>

body{

margin:0;

display:flex;
justify-content:center;
align-items:center;

height:100vh;

font-family:Arial,sans-serif;

background:
linear-gradient(
135deg,
#fdf6ec,
#dbeafe
);

}

.auth-card{

width:350px;

background:white;

padding:35px;

border-radius:25px;

box-shadow:
0 10px 25px rgba(
0,
0,
0,
0.1
);

background-image:
repeating-linear-gradient(
white,
white 29px,
#dbeafe 30px
);

}

h2{

text-align:center;

margin-bottom:25px;

color:#8b5e3c;

}

input{

width:100%;

padding:12px;

margin-bottom:15px;

border-radius:10px;

border:1px solid #ddd;

box-sizing:border-box;

}

button{

width:100%;

padding:12px;

border:none;

border-radius:10px;

background:#8b5e3c;

color:white;

font-size:16px;

cursor:pointer;

transition:.3s;

}

button:hover{

opacity:.9;

transform:
translateY(-2px);

}

.login-link{

text-align:center;

margin-top:15px;

}

.login-link a{

color:#8b5e3c;

text-decoration:none;

font-weight:bold;

}

#toast{

visibility:hidden;

min-width:280px;

padding:15px 20px;

position:fixed;

top:20px;
right:20px;

border-radius:12px;

color:white;

z-index:99999;

font-weight:bold;

box-shadow:
0 10px 25px rgba(0,0,0,.15);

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

</head>

<body>

<div class="auth-card">

<h2>

Create Account

</h2>


<form
method="POST"
action="/register">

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

<input
type="password"
name="password_confirmation"
placeholder="Confirm Password"
required>

<button type="submit">

Register

</button>

</form>

<div class="login-link">

Already have account?

<a href="/login">

Login

</a>

</div>

</div>

<div id="toast"></div>

<script>

function showToast(message,type){

let toast =
document.getElementById('toast');

toast.innerHTML =
message;

toast.className =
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


@if ($errors->any())

<script>

document.addEventListener(
'DOMContentLoaded',
function(){

showToast(
@json($errors->first()),
"error"
);

});

</script>

@endif

</body>
</html>