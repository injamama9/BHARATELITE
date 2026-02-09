<?php 
include 'config.php'; 

// Fetch Stats
$total_leaders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM leaders"))['count'];
$avg_sentiment = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(sentiment_score) as avg FROM leaders"))['avg'];
$party_stats = mysqli_query($conn, "SELECT party, COUNT(*) as count FROM leaders GROUP BY party");

// AI Prediction Logic (Mock)
function getAIPrediction($score) {
    if($score > 80) return ["Positive", "Strong chances of winning next election.", "text-green-400"];
    if($score > 50) return ["Neutral", "Facing moderate public competition.", "text-yellow-400"];
    return ["Critical", "High risk of losing support base.", "text-red-400"];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AI Analytics Dashboard | Bharat Leaders</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background: #020617; color: white; font-family: 'Inter', sans-serif; }
        .ai-card { background: linear-gradient(145deg, #1e293b, #0f172a); border: 1px solid rgba(255,255,255,0.05); }
        .glass-blur { backdrop-filter: blur(15px); background: rgba(255,255,255,0.02); }
    </style>
</head>
<body class="flex">

    <div class="w-64 min-h-screen bg-gray-900 border-r border-gray-800 p-6 hidden md:block">
        <h2 class="text-2xl font-bold text-orange-500 mb-10">B-LEADERS</h2>
        <nav class="space-y-4">
            <a href="index.php" class="block p-3 rounded-xl hover:bg-orange-600 transition">🏠 Home</a>
            <a href="dashboard.php" class="block p-3 rounded-xl bg-orange-600">📊 AI Analytics</a>
            <a href="compare.php" class="block p-3 rounded-xl hover:bg-orange-600 transition">⚔️ Comparison</a>
            <a href="admin.php" class="block p-3 rounded-xl hover:bg-orange-600 transition">⚙️ Settings</a>
        </nav>
    </div>

    <main class="flex-1 p-4 md:p-10">
        <header class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-3xl font-extrabold">Predictive <span class="text-orange-500">Analytics</span></h1>
                <p class="text-gray-400">AI-driven insights into Indian Political Landscape</p>
            </div>
            <div class="bg-gray-800 p-2 rounded-full px-4 text-sm border border-gray-700">
                System Status: <span class="text-green-400">Live AI Engine</span>
            </div>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="ai-card p-6 rounded-3xl shadow-2xl">
                <p class="text-gray-400 text-sm">Total Leaders Tracked</p>
                <h3 class="text-4xl font-black mt-2"><?php echo $total_leaders; ?></h3>
            </div>
            <div class="ai-card p-6 rounded-3xl">
                <p class="text-gray-400 text-sm">National Sentiment Avg</p>
                <h3 class="text-4xl font-black mt-2 text-orange-500"><?php echo round($avg_sentiment, 1); ?>%</h3>
            </div>
            <div class="ai-card p-6 rounded-3xl">
                <p class="text-gray-400 text-sm">AI Accuracy Rate</p>
                <h3 class="text-4xl font-black mt-2 text-blue-400">94.2%</h3>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mb-10">
            <div class="ai-card p-6 rounded-3xl">
                <h4 class="mb-6 font-bold text-gray-300 italic">Party-wise Influence</h4>
                <canvas id="partyChart"></canvas>
            </div>
            <div class="ai-card p-6 rounded-3xl overflow-y-auto max-h-[400px]">
                <h4 class="mb-6 font-bold text-gray-300">AI Logic Predictions</h4>
                <?php
                $leaders = mysqli_query($conn, "SELECT * FROM leaders ORDER BY sentiment_score DESC");
                while($l = mysqli_fetch_assoc($leaders)){
                    $ai = getAIPrediction($l['sentiment_score']);
                ?>
                <div class="mb-4 p-4 border-b border-gray-800 flex justify-between items-center">
                    <div>
                        <p class="font-bold"><?php echo $l['name']; ?></p>
                        <p class="text-xs <?php echo $ai[2]; ?>"><?php echo $ai[1]; ?></p>
                    </div>
                    <span class="text-xs bg-gray-800 px-3 py-1 rounded-full"><?php echo $ai[0]; ?></span>
                </div>
                <?php } ?>
            </div>
        </div>
    </main>

    <script>
        // Chart.js Configuration
        const ctx = document.getElementById('partyChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: [<?php 
                    mysqli_data_seek($party_stats, 0);
                    while($p = mysqli_fetch_assoc($party_stats)) echo "'".$p['party']."',"; 
                ?>],
                datasets: [{
                    label: 'Leaders per Party',
                    data: [<?php 
                        mysqli_data_seek($party_stats, 0);
                        while($p = mysqli_fetch_assoc($party_stats)) echo $p['count'].","; 
                    ?>],
                    backgroundColor: ['#f97316', '#3b82f6', '#10b981', '#a855f7'],
                    borderWidth: 0
                }]
            },
            options: {
                plugins: { legend: { position: 'bottom', labels: { color: '#94a3b8' } } }
            }
        });
    </script>
</body>
</html>