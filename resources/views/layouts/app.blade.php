<!DOCTYPE html>
<html>

<head>

<title>Daily Journal</title>

@vite(['resources/css/app.css'])

<style>

body{
    margin:0;
    font-family:Arial,sans-serif;

    background:
    linear-gradient(
        135deg,
        #fff8dc,
        #f5deb3
    );

    min-height:100vh;
}

.navbar{

    display:flex;
    justify-content:space-between;
    align-items:center;

    padding:15px 30px;

    background:#8b5e3c;
    color:white;
}

.navbar a{
    color:white;
    text-decoration:none;
    margin-left:20px;
    
}

.navbar a{

text-decoration:none;

padding:10px 15px;

border-radius:10px;

transition:all .3s ease;

font-weight:bold;

color:white;

display:inline-block;

}

.navbar a:hover{

background:rgba(
255,
255,
255,
0.2
);

transform:
translateY(-3px);

box-shadow:
0 5px 15px rgba(
0,
0,
0,
0.2
);

}

.container{
    padding:30px;
}

</style>

</head>

<body>

<div class="navbar">

<div>
📓 Daily Journal
</div>

<div>

<a href="/dashboard">
Dashboard
</a>

<a href="/profile">

Profile

</a>

<a href="/logout">
Logout
</a>

</div>

</div>

@yield('content')

</body>

</html>