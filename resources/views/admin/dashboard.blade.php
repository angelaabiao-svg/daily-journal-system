@extends('layouts.admin')

@section('content')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

.stats{

display:grid;

grid-template-columns:
repeat(3,1fr);

gap:20px;

margin-bottom:30px;

}

.stat-card{

background:white;

padding:25px;

border-radius:20px;

text-align:center;

box-shadow:
0 10px 20px rgba(
0,
0,
0,
0.1
);

}

.number{

font-size:35px;
font-weight:bold;

color:#8b5e3c;

}

.card{

background:white;

padding:25px;

border-radius:20px;

margin-bottom:20px;

box-shadow:
0 10px 20px rgba(
0,
0,
0,
0.1
);

}

.user-item{
    display:flex;
    align-items:center;
    gap:10px;
    padding:12px 15px;
    margin-bottom:10px;
    border-radius:12px;
    cursor:pointer;
    background:#f8f8f8;
    transition:0.25s ease;
    border:1px solid transparent;
    font-weight:500;
}

.user-item:hover{
    background:#fff;
    transform:translateX(6px);
    border-color:#8b5e3c;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
}


.modal button{
    margin-top:15px;
    padding:10px 16px;
    border:none;
    border-radius:10px;
    cursor:pointer;
    background:#8b5e3c;
    color:white;
    font-weight:600;
    transition:0.25s ease;
}

.modal button:hover{
    background:#6f452c;
    transform:scale(1.05);
}

.dashboard-grid{
    display:grid;
    grid-template-columns: 2fr 1fr;
    gap:20px;
    align-items:start;
}

.chart-card canvas{
    max-height:300px;   /* 👈 resize graph */
}

.user-card{
    max-height:400px;
    overflow-y:auto;
}

</style>


<h1>

Dashboard

</h1>


<div class="stats">

<div class="stat-card">

<h3>Total Users</h3>

<div class="number">

{{ $totalUsers }}

</div>

</div>


<div class="stat-card">

<h3>Active Users</h3>

<div class="number">

{{ $activeUsers }}

</div>

</div>


<div class="stat-card">

<h3>Inactive Users</h3>

<div class="number">

{{ $inactiveUsers }}

</div>

</div>

</div>



<div class="dashboard-grid">

    <div class="card chart-card">
        <h2>User Activity Graph</h2>
        <canvas id="activityChart"></canvas>
    </div>

    <div class="card user-card">
        <h2>Users List</h2>

        @foreach($users as $user)
        <div class="user-item"
            onclick="showUser('{{ $user->name }}', {{ $user->journals_count }})">
            👤 {{ $user->name }}
        </div>
        @endforeach
    </div>

</div>


</div>



<div
id="userModal"
class="modal"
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
padding:30px;
border-radius:20px;
width:400px;">

<h2
id="username">

</h2>

<p
id="journalCount">

</p>

<button
onclick="
closeModal()
">

Close

</button>

</div>

</div>


<script>

const chart = new Chart(document.getElementById('activityChart'), {
    type: 'pie',
    data: {
        labels: ['Active Users', 'Inactive Users'],
        datasets: [{
            data: [{{$activeUsers}}, {{$inactiveUsers}}],
            backgroundColor: [
                '#8b5e3c',   // Active (your theme brown)
                '#d6c2b2'    // Inactive (soft beige)
            ],
            borderColor: [
                '#ffffff',
                '#ffffff'
            ],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                labels: {
                    color: '#333',
                    font: {
                        size: 14
                    }
                }
            }
        },
        onClick: (event, elements) => {

            if (!elements.length) return;

            const index = elements[0].index;

            let users = [];

            if (index === 0) {
                users = activeUsers;
                openModalList("Active Users", users);
            } else {
                users = inactiveUsers;
                openModalList("Inactive Users", users);
            }
        }
    }
});


function openModalList(title, users){
    document.getElementById('userModal').style.display = 'flex';
    document.getElementById('modalTitle').innerText = title;

    let html = "";

    users.forEach(u => {
        html += `<div style="padding:8px;border-bottom:1px solid #eee;">
                    👤 ${u.name}
                 </div>`;
    });

    document.getElementById('modalList').innerHTML = html;
}

function showUser(
name,
count
){

document
.getElementById(
'userModal'
)
.style.display=
'flex';

document
.getElementById(
'username'
)
.innerHTML=
name;

document
.getElementById(
'journalCount'
)
.innerHTML=
'Journal Entries: '
+count;

}


function closeModal(){

document
.getElementById(
'userModal'
)
.style.display=
'none';

}

</script>

@endsection