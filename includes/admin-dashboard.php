<!-- Stats Cards -->
<div class="stats">
<?php
$cards = [
    ['icon' => 'people',           'title' => 'Users',             'value' => $users_count ?? 0,      'color' => '#4CAF50'], // green
    ['icon' => 'assignment',       'title' => 'Tasks',             'value' => $tasks_count ?? 0,      'color' => '#2196F3'], // blue
    ['icon' => 'warning',          'title' => 'Overdue Tasks',     'value' => $Overdue_count ?? 0,    'color' => '#F44336'], // red
    ['icon' => 'check_circle',     'title' => 'Tasks Completed',   'value' => $completed_count ?? 0,  'color' => '#4CAF50'], // green
    ['icon' => 'hourglass_top',    'title' => 'Pending Tasks',     'value' => $pending_count ?? 0,    'color' => '#FFC107'], // amber/yellow
    ['icon' => 'autorenew',        'title' => 'In Progress Tasks', 'value' => $inprogress_count ?? 0, 'color' => '#FF9800']  // orange
];

foreach ($cards as $card):
?>
    <div class="stat-card">
        <span class="material-symbols-rounded" style="color: <?= $card['color'] ?>; font-size: 40px;">
            <?= $card['icon'] ?>
        </span>
        <div class="box">
            <div class="info-text">
                <p><?= $card['title'] ?></p>
                <p><span><?= $card['value'] ?></span></p>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>


<!-- Charts -->
<div class="charts">
  <div class="chart-card">
    <h3>Users Overview</h3>
    <canvas id="usersChart"></canvas>
  </div>
  <div class="chart-card">
    <h3>Tasks Chart</h3>
    <canvas class="pie" id="tasksChart"></canvas>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded',()=>{

  
    const completedCount = <?= $completed_count?? 0 ?>;
    const pendingCount   = <?= $pending_count?? 0 ?>;
    const inProgressCount= <?= $inprogress_count ?? 0 ?>;

    // Tasks Pie
    new Chart(document.getElementById('tasksChart').getContext('2d'), {
        type:'pie',
        data: {
            labels:['Overdue','Completed','Pending'],
            datasets:[{data:[inProgressCount,completedCount,pendingCount],
            backgroundColor:['#E50046','#59AC77','#FCB53B'],hoverOffset:4}]
        },
        options:{responsive:true}
    });

    // Users Line
    new Chart(document.getElementById('usersChart').getContext('2d'), {
        type:'line',
        data:{
            labels: <?= $labels ?>,
            datasets:[{label:'New Users',data:<?= $counts_chart ?>,borderColor:'#4caf50',backgroundColor:'rgba(76,175,80,0.2)',fill:true,tension:0.4}]
        },
        options:{responsive:true}
    });
});
</script>
