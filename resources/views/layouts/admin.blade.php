<!DOCTYPE html>
<html>

<head>

<title>Admin Panel</title>

<style>

body{

margin:0;
font-family:Arial,sans-serif;

background:
linear-gradient(
135deg,
#fdf6ec,
#dbeafe
);

}

.navbar{

display:flex;
justify-content:space-between;
align-items:center;

padding:15px 30px;

background:#8b5e3c;

color:white;

}

.nav-links{

display:flex;
gap:15px;

}

.nav-links a{

color:white;

text-decoration:none;

padding:10px 15px;

border-radius:10px;

transition:.3s;

font-weight:bold;

display:inline-block;

}

.nav-links a:hover{

background:
rgba(255,255,255,.2);

transform:
translateY(-3px);

}

.container{

padding:30px;

}

.card{

background:white;

padding:25px;

border-radius:20px;

margin-bottom:20px;

box-shadow:
0 10px 25px rgba(0,0,0,.1);

}

</style>

</head>

<body>

<div class="navbar">

<div>

Admin Panel

</div>

<div class="nav-links">

<a href="/admin/dashboard">

Dashboard

</a>

<a href="/admin/users">

Users

</a>

<a href="/admin/journals">

Journals

</a>

<a href="/logout">

Logout

</a>

</div>

</div>

<div class="container">

@yield('content')

</div>

</body>
</html>