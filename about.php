<?php 
include 'config.php'; 

// Database se live count nikalne ke liye
$count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM leaders");
$stats = mysqli_fetch_assoc($count_query);
$total_leaders = $stats['total'];
?>
<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Bharat Leaders Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #020617; color: white; font-family: 'Inter', sans-serif; }
        .glass-effect { 
            background: rgba(255, 255, 255, 0.03); 
            backdrop-filter: blur(15px); 
            border: 1px solid rgba(255, 255, 255, 0.08); 
        }
        .text-gradient {
            background: linear-gradient(to right, #f97316, #6366f1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="overflow-x-hidden">

    <nav class="p-6 flex justify-between items-center max-w-7xl mx-auto">
        <a href="index.php" class="text-2xl font-black tracking-tighter">BHARAT<span class="text-orange-500">LEADERS</span></a>
        <a href="index.php" class="px-5 py-2 glass-effect rounded-full text-sm hover:bg-white/10 transition">Back to Home</a>
    </nav>

    <section class="max-w-7xl mx-auto px-6 py-20 text-center">
        <h1 class="text-5xl md:text-7xl font-black mb-6">India's Digital <br><span class="text-gradient">Leaderboard Portal</span></h1>
        <p class="text-gray-400 text-lg md:text-xl max-w-2xl mx-auto leading-relaxed">
            Humne ek aisa platform banaya hai jahan Bharat ke sabhi pramukh netaon (Leaders) ki jaankari ek hi jagah milti hai. Humara maksad political transparency aur public awareness ko badhava dena hai.
        </p>
    </section>

    <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-8 mb-24">
        <div class="glass-effect p-8 rounded-[2rem] text-center transform hover:-translate-y-2 transition">
            <i class="fas fa-users text-4xl text-orange-500 mb-4"></i>
            <h2 class="text-4xl font-black"><?= $total_leaders ?>+</h2>
            <p class="text-gray-500 uppercase text-xs font-bold tracking-widest mt-2">Verified Leaders</p>
        </div>
        <div class="glass-effect p-8 rounded-[2rem] text-center transform hover:-translate-y-2 transition">
            <i class="fas fa-chart-line text-4xl text-indigo-500 mb-4"></i>
            <h2 class="text-4xl font-black">Live</h2>
            <p class="text-gray-500 uppercase text-xs font-bold tracking-widest mt-2">Sentiment Tracking</p>
        </div>
        <div class="glass-effect p-8 rounded-[2rem] text-center transform hover:-translate-y-2 transition">
            <i class="fas fa-shield-alt text-4xl text-emerald-500 mb-4"></i>
            <h2 class="text-4xl font-black">100%</h2>
            <p class="text-gray-500 uppercase text-xs font-bold tracking-widest mt-2">Accurate Data</p>
        </div>
    </div>

    <section class="max-w-5xl mx-auto px-6 mb-24">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="space-y-6">
                <h3 class="text-3xl font-bold">Aapko Is Website Pe Kya Milega?</h3>
                <ul class="space-y-4">
                    <li class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-orange-500 mt-1"></i>
                        <span>Bharat ke sabhi **Chief Ministers (CMs)** ki list.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-orange-500 mt-1"></i>
                        <span>Top **MPs aur Politicians** ki profile photos ke saath details.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-orange-500 mt-1"></i>
                        <span>Public sentiment aur performance tracking dashboard.</span>
                    </li>
                </ul>
            </div>
            <div class="relative">
                <div class="absolute -inset-4 bg-gradient-to-r from-orange-500 to-indigo-500 rounded-full blur-3xl opacity-20"></div>
                <div class="relative glass-effect p-2 rounded-[2rem]">
                    <img src="https://images.unsplash.com/photo-1529107386315-e1a2ed48a620?auto=format&fit=crop&q=80&w=800" class="rounded-[1.8rem]" alt="Political Transparency">
                </div>
            </div>
        </div>
    </section>

    <footer class="py-12 border-t border-white/5 text-center">
        <p class="text-gray-500 text-sm italic">"Desh ki pragati netaon ki jaankari se shuru hoti hai."</p>
        <p class="mt-4 font-bold text-gray-400">&copy; 2026 Bharat Leaders Portal</p>
    </footer>

</body>
</html>