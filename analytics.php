<?php 
include 'config.php'; 

// Statistical Queries
$total_leaders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM leaders"))['count'] ?? 0;
$avg_res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(sentiment_score) as avg FROM leaders"));
$avg_sentiment = $avg_res['avg'] ?? 0;
$party_stats = mysqli_query($conn, "SELECT party, COUNT(*) as count, AVG(sentiment_score) as p_avg FROM leaders GROUP BY party");

// AI Logic Engine
function getInsights($score) {
    if($score >= 85) return ["Dominant", "High probability of landslide victory.", "bg-green-500/20 text-green-400", "border-green-500"];
    if($score >= 60) return ["Stable", "Maintaining stronghold but needs outreach.", "bg-blue-500/20 text-blue-400", "border-blue-500"];
    if($score >= 40) return ["At Risk", "Anti-incumbency factors detected.", "bg-yellow-500/20 text-yellow-400", "border-yellow-500"];
    return ["Critical", "Urgent brand repositioning required.", "bg-red-500/20 text-red-400", "border-red-500"];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Command Center | Bharat Leaders</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { background: #020617; color: #e2e8f0; font-family: 'Inter', sans-serif; }
        .neon-border { border: 1px solid rgba(249, 115, 22, 0.2); box-shadow: 0 0 15px rgba(249, 115, 22, 0.05); }
        .ai-gradient { background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%); }
        .header-font { font-family: 'Orbitron', sans-serif; }
    </style>
</head>
<body class="flex flex-col md:flex-row min-h-screen">

    <aside class="w-full md:w-64 bg-gray-950 border-r border-gray-800 p-6 space-y-8">
        <div class="header-font text-xl font-bold text-orange-500 tracking-tighter">AI.BHARAT</div>
        <nav class="space-y-2">
            <a href="index.php" class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-900 transition text-gray-400 hover:text-white"><span>🏠</span> Dashboard</a>
            <a href="#" class="flex items-center gap-3 p-3 rounded-xl bg-orange-600/10 text-orange-500 border border-orange-600/20 font-semibold"><span>📊</span> AI Analytics</a>
            <a href="compare.php" class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-900 transition text-gray-400 hover:text-white"><span>⚔️</span> Comparison</a>
        </nav>
    </aside>

    <main class="flex-1 p-6 md:p-10 overflow-y-auto">
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
            <div>
                <h1 class="header-font text-3xl font-bold tracking-widest text-white uppercase">Neural <span class="text-orange-500">Insights</span></h1>
                <p class="text-gray-500 text-sm italic mt-1">Real-time political data processing active...</p>
            </div>
            <div class="flex gap-4">
                <div class="bg-gray-900 px-4 py-2 rounded-lg border border-gray-800 text-xs text-green-400 flex items-center gap-2">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                    </span>
                    AI ENGINE ACTIVE
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <?php 
                $cards = [
                    ['Total Data Points', $total_leaders * 140, 'text-blue-400'],
                    ['National Sentiment', round($avg_sentiment, 1).'%', 'text-orange-500'],
                    ['Market Volatility', 'Low', 'text-green-400'],
                    ['Leaders Analyzed', $total_leaders, 'text-purple-400']
                ];
                foreach($cards as $card):
            ?>
            <div class="ai-gradient neon-border p-6 rounded-2xl">
                <p class="text-gray-500 text-xs uppercase font-bold tracking-wider"><?= $card[0] ?></p>
                <h2 class="text-3xl font-black mt-1 <?= $card[2] ?> tracking-tight"><?= $card[1] ?></h2>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            
            <div class="xl:col-span-2 ai-gradient p-8 rounded-3xl border border-gray-800">
                <h3 class="header-font text-lg mb-6 text-gray-300">Party Influence Matrix</h3>
                <div class="h-[400px]">
                    <canvas id="mainAiChart"></canvas>
                </div>
            </div>

            <div class="ai-gradient p-6 rounded-3xl border border-gray-800 max-h-[500px] overflow-y-auto">
                <h3 class="header-font text-sm mb-6 text-orange-500 tracking-widest uppercase">Predictive Logs</h3>
                <div class="space-y-4">
                    <?php
                    mysqli_data_seek($leaders, 0); 
                    $leaders = mysqli_query($conn, "SELECT * FROM leaders ORDER BY sentiment_score DESC LIMIT 10");
                    while($l = mysqli_fetch_assoc($leaders)):
                        $insight = getInsights($l['sentiment_score']);
                    ?>
                    <div class="p-4 rounded-xl border-l-4 <?= $insight[3] ?> bg-gray-900/50 hover:bg-gray-800 transition group">
                        <div class="flex justify-between mb-1">
                            <span class="font-bold text-sm text-gray-200"><?= $l['name'] ?></span>
                            <span class="text-[10px] px-2 py-0.5 rounded-full <?= $insight[2] ?>"><?= $insight[0] ?></span>
                        </div>
                        <p class="text-xs text-gray-500 group-hover:text-gray-400"><?= $insight[1] ?></p>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>

    </main>

    <script>
        const ctx = document.getElementById('mainAiChart').getContext('2d');
        
        // Gradient for chart
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(249, 115, 22, 0.4)');
        gradient.addColorStop(1, 'rgba(249, 115, 22, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: [<?php 
                    mysqli_data_seek($party_stats, 0);
                    while($p = mysqli_fetch_assoc($party_stats)) echo "'".$p['party']."',"; 
                ?>],
                datasets: [{
                    label: 'Sentiment Score',
                    data: [<?php 
                        mysqli_data_seek($party_stats, 0);
                        while($p = mysqli_fetch_assoc($party_stats)) echo $p['p_avg'].","; 
                    ?>],
                    borderColor: '#f97316',
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 6,
                    pointBackgroundColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, grid: { color: '#1e293b' }, ticks: { color: '#94a3b8' } },
                    x: { grid: { display: false }, ticks: { color: '#94a3b8' } }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    </script>
</body>
</html>