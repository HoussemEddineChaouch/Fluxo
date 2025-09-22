<!-- Stats Cards -->
<div class="stats">
<?php
$cards = [
    ['icon' => 'assignment',        'title' => 'My Tasks',           'value' => $myTasks_count ?? 0,     'color' => '#2196F3'], // blue
    ['icon' => 'check_circle',      'title' => 'Completed Tasks',    'value' => $myCompleted_count ?? 0, 'color' => '#4CAF50'], // green
    ['icon' => 'hourglass_top',     'title' => 'Pending Tasks',      'value' => $myPending_count ?? 0,   'color' => '#FFC107'], // amber/yellow
    ['icon' => 'autorenew',         'title' => 'In Progress Tasks', 'value' => $myInprogress_count ?? 0,'color' => '#FF9800'], // orange
    ['icon' => 'today',             'title' => 'Tasks Due Today',   'value' => $myDueToday_count ?? 0,  'color' => '#F44336'], // red
    ['icon' => 'event',             'title' => 'Tasks Next Week',   'value' => $myDueNextWeek_count ?? 0,'color' => '#673AB7']  // purple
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
    <h3>Employee Performance</h3>
    <canvas id="employeeChart"></canvas>
  </div>
  <div class="chart-card">
    <h3>Tasks Overview</h3>
    <canvas class="pie" id="tasksEmployerChart"></canvas>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded',()=>{
    const completedCount = <?= $myCompleted_count ?? 0 ?>;
    const pendingCount   = <?= $myPending_count ?? 0 ?>;
    const inProgressCount= <?= $myInprogress_count ?? 0 ?>;

    // Pie chart
    new Chart(document.getElementById('tasksEmployerChart').getContext('2d'), {
        type:'pie',
        data:{labels:['Pending','Completed','In Progress'],datasets:[{data:[pendingCount,completedCount,inProgressCount],backgroundColor:['#FCB53B','#59AC77','#0095E5'],hoverOffset:4}]},
        options:{responsive:true}
    });

    // Line chart
    new Chart(document.getElementById('employeeChart').getContext('2d'), {
        type:'line',
        data:{labels: <?= $chartLabels ?>, datasets:[{label:'Tasks Completed',data:<?= $chartCounts ?>,borderColor:'#4caf50',backgroundColor:'rgba(76,175,80,0.2)',fill:true,tension:0.3}]},
        options:{responsive:true}
    });
});
</script>
