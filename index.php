<?php 
include 'config.php'; 

// --- Filter & Sorting Logic ---
$whereClause = "WHERE 1=1";
if(isset($_GET['search']) && !empty($_GET['search'])){
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $whereClause .= " AND (name LIKE '%$search%' OR constituency LIKE '%$search%')";
}
if(isset($_GET['party']) && !empty($_GET['party'])){
    $party = mysqli_real_escape_string($conn, $_GET['party']);
    $whereClause .= " AND party = '$party'";
}
if(isset($_GET['designation']) && !empty($_GET['designation'])){
    $desig = mysqli_real_escape_string($conn, $_GET['designation']);
    $whereClause .= " AND designation = '$desig'";
}
$orderBy = "ORDER BY sentiment_score DESC";
if(isset($_GET['sort'])){
    if($_GET['sort'] == 'az') $orderBy = "ORDER BY name ASC";
    if($_GET['sort'] == 'za') $orderBy = "ORDER BY name DESC";
    if($_GET['sort'] == 'sent_low') $orderBy = "ORDER BY sentiment_score ASC";
}

$result = mysqli_query($conn, "SELECT * FROM leaders $whereClause $orderBy");
$party_list = mysqli_query($conn, "SELECT DISTINCT party FROM leaders");

// Dashboard Stats
$total_leaders = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM leaders"));
$total_cms = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM leaders WHERE designation='CM'"));
$avg_sentiment = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(sentiment_score) as avg FROM leaders"))['avg'];
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bharat Leaders | Premium Analytics</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root { --primary: #6366f1; --accent: #f97316; }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: radial-gradient(circle at top left, #1e1b4b, #0f172a 50%);
            color: #f8fafc; 
        }
        .glass-card { 
            background: rgba(30, 41, 59, 0.4); 
            backdrop-filter: blur(16px); 
            border: 1px solid rgba(255, 255, 255, 0.05); 
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .glass-card:hover { 
            background: rgba(30, 41, 59, 0.6); 
            border-color: var(--primary);
            transform: translateY(-8px);
        }
        .nav-link { position: relative; transition: color 0.3s; }
        .nav-link::after { 
            content: ''; position: absolute; width: 0; height: 2px; 
            bottom: -4px; left: 0; background: var(--accent); 
            transition: width 0.3s; 
        }
        .nav-link:hover::after { width: 100%; }
        
        @keyframes pulse-border {
            0% { box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.4); }
            70% { box-shadow: 0 0 0 15px rgba(99, 102, 241, 0); }
            100% { box-shadow: 0 0 0 0 rgba(99, 102, 241, 0); }
        }
        .active-pulse { animation: pulse-border 2s infinite; }
    </style>
</head>
<body class="overflow-x-hidden">

    <nav class="sticky top-0 z-50 px-6 py-4 bg-slate-950/80 backdrop-blur-xl border-b border-white/5">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-3 group cursor-pointer">
                <div class="w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-500/20 group-hover:rotate-12 transition-transform">
                    <i class="fas fa-crown text-white"></i>
                </div>
                <div>
                    <h1 class="text-xl font-extrabold tracking-tighter">BHARAT<span class="text-indigo-400">ELITE</span></h1>
                    <p class="text-[10px] uppercase tracking-[3px] text-gray-500 font-bold leading-none">Leaders Portal</p>
                </div>
            </div>
            
            <div class="hidden md:flex gap-8 text-sm font-semibold">
                <a href="#" class="nav-link text-white">Home</a>
                <a href="dashboard.php" class="nav-link text-gray-400 hover:text-white">Dashboard</a>
                <!-- <a href="analytics.php" class="nav-link text-gray-400 hover:text-white">Analytics</a> -->
                <a href="admin.php" class="bg-indigo-600 px-5 py-2.5 rounded-full hover:bg-indigo-500 transition shadow-lg shadow-indigo-600/20">Add New Leader</a>
            </div>
            
            <button class="md:hidden text-2xl"><i class="fas fa-bars"></i></button>
        </div>
    </nav>

    <section id="dashboard" class="max-w-7xl mx-auto px-6 pt-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div data-aos="fade-up" class="glass-card p-6 rounded-[2rem]">
                <div class="flex justify-between items-center mb-4">
                    <div class="w-10 h-10 bg-indigo-500/20 rounded-xl flex items-center justify-center text-indigo-400">
                        <i class="fas fa-users"></i>
                    </div>
                    <span class="text-xs text-green-400 font-bold">+12% Inc.</span>
                </div>
                <h4 class="text-gray-400 text-xs font-bold uppercase tracking-widest">Total Active Leaders</h4>
                <p class="text-3xl font-black mt-1"><?= $total_leaders ?></p>
            </div>
            <div data-aos="fade-up" data-aos-delay="100" class="glass-card p-6 rounded-[2rem]">
                <div class="flex justify-between items-center mb-4">
                    <div class="w-10 h-10 bg-orange-500/20 rounded-xl flex items-center justify-center text-orange-400">
                        <i class="fas fa-landmark"></i>
                    </div>
                </div>
                <h4 class="text-gray-400 text-xs font-bold uppercase tracking-widest">Chief Ministers</h4>
                <p class="text-3xl font-black mt-1"><?= $total_cms ?></p>
            </div>
            <div data-aos="fade-up" data-aos-delay="200" class="glass-card p-6 rounded-[2rem]">
                <div class="flex justify-between items-center mb-4">
                    <div class="w-10 h-10 bg-emerald-500/20 rounded-xl flex items-center justify-center text-emerald-400">
                        <i class="fas fa-smile"></i>
                    </div>
                </div>
                <h4 class="text-gray-400 text-xs font-bold uppercase tracking-widest">Avg. Sentiment</h4>
                <p class="text-3xl font-black mt-1"><?= round($avg_sentiment, 1) ?>%</p>
            </div>
            <div data-aos="fade-up" data-aos-delay="300" class="glass-card p-6 rounded-[2rem] bg-indigo-600/20">
                <div class="flex justify-between items-center mb-4">
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center text-white">
                        <i class="fas fa-bolt"></i>
                    </div>
                </div>
                <h4 class="text-white/60 text-xs font-bold uppercase tracking-widest">System Status</h4>
                <p class="text-xl font-black mt-1 text-white">Operational</p>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 mt-12">
        <div class="glass-card p-4 rounded-[2.5rem] border-indigo-500/20">
            <form class="grid grid-cols-1 md:grid-cols-5 gap-4" method="GET">
                <div class="relative">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
                    <input type="text" name="search" value="<?= $_GET['search'] ?? '' ?>" placeholder="Search identity..." class="w-full bg-slate-800/50 border border-white/5 rounded-2xl py-3 pl-12 pr-4 outline-none focus:border-indigo-500 transition">
                </div>
                <select name="party" class="bg-slate-800/50 border border-white/5 rounded-2xl px-4 outline-none focus:border-indigo-500 appearance-none">
                    <option value="">All Parties</option>
                    <?php while($p = mysqli_fetch_assoc($party_list)): ?>
                        <option value="<?= $p['party'] ?>" <?= (isset($_GET['party']) && $_GET['party'] == $p['party']) ? 'selected' : '' ?>><?= $p['party'] ?></option>
                    <?php endwhile; ?>
                </select>
                <select name="designation" class="bg-slate-800/50 border border-white/5 rounded-2xl px-4 outline-none focus:border-indigo-500 appearance-none">
                    <option value="">Roles</option>
                    <option value="CM" <?= (isset($_GET['designation']) && $_GET['designation'] == 'CM') ? 'selected' : '' ?>>Chief Ministers</option>
                    <option value="MP" <?= (isset($_GET['designation']) && $_GET['designation'] == 'MP') ? 'selected' : '' ?>>Members of Parliament</option>
                </select>
                <select name="sort" class="bg-slate-800/50 border border-white/5 rounded-2xl px-4 outline-none focus:border-indigo-500 appearance-none">
                    <option value="sent_high">Top Rated</option>
                    <option value="az">Alphabetic (A-Z)</option>
                </select>
                <button type="submit" class="bg-white text-indigo-950 font-extrabold rounded-2xl hover:bg-indigo-100 transition shadow-xl">
                    UPDATE RESULTS
                </button>
            </form>
        </div>
    </section>

 <main class="max-w-7xl mx-auto px-6 py-16 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
        <?php while($row = mysqli_fetch_assoc($result)): 
            $theme_color = ($row['party'] == 'BJP') ? 'orange' : (($row['party'] == 'INC') ? 'blue' : 'emerald');
        ?>
            <div data-aos="zoom-in" class="glass-card rounded-[3rem] p-8 group">
                <div class="relative mb-8">
                    <div class="absolute -inset-1 bg-gradient-to-r from-indigo-500 to-orange-500 rounded-[2.5rem] blur opacity-20 group-hover:opacity-60 transition duration-1000"></div>
                    <div class="relative bg-slate-900 rounded-[2.5rem] overflow-hidden aspect-square border-2 border-white/5">
                        <img src="<?= $row['image_url'] ?>" 
                             onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($row['name']) ?>&background=random&size=400&color=fff&bold=true'" 
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        
                        <div class="absolute top-4 right-4 bg-<?= $theme_color ?>-500 text-white text-[10px] font-black px-4 py-1.5 rounded-full shadow-2xl">
                            <?= $row['party'] ?>
                        </div>
                    </div>
                </div>

                <div class="space-y-2">
                    <p class="text-xs font-bold text-indigo-400 uppercase tracking-widest"><?= $row['designation'] ?></p>
                    <h3 class="text-3xl font-black group-hover:text-indigo-400 transition"><?= $row['name'] ?></h3>
                    <div class="flex items-center gap-2 text-gray-500 text-sm">
                        <i class="fas fa-location-arrow text-[10px]"></i>
                        <span><?= $row['constituency'] ?></span>
                    </div>
                </div>

                <div class="mt-8 flex items-center justify-between border-t border-white/5 pt-6">
                    <div>
                        <p class="text-[10px] uppercase font-bold text-gray-500 mb-1">Approval Score</p>
                        <div class="flex items-center gap-2">
                            <span class="text-2xl font-black text-white"><?= $row['sentiment_score'] ?>%</span>
                            <div class="w-12 h-1.5 bg-gray-800 rounded-full overflow-hidden">
                                <div class="h-full bg-indigo-500" style="width: <?= $row['sentiment_score'] ?>%"></div>
                            </div>
                        </div>
                    </div>
                    <button onclick="openModal(<?= htmlspecialchars(json_encode($row)) ?>)" class="w-14 h-14 bg-white text-indigo-950 rounded-full flex items-center justify-center hover:scale-110 transition active-pulse">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        <?php endwhile; ?>
    </main>

    <div id="leaderModal" class="fixed inset-0 z-[100] hidden bg-slate-950/95 backdrop-blur-2xl flex items-center justify-center p-6">
        <div class="bg-slate-900 w-full max-w-5xl rounded-[3rem] border border-white/10 shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
            <div class="p-8 flex justify-between items-center border-b border-white/5">
                <span class="text-xs font-black uppercase tracking-[5px] text-gray-500">Profile Dossier</span>
                <button onclick="closeModal()" class="w-10 h-10 rounded-full bg-white/5 hover:bg-white/10 flex items-center justify-center transition">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="p-10 overflow-y-auto" id="printable-area">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                    <div class="space-y-8">
                        <img id="m_image" 
                             onerror="this.src='https://ui-avatars.com/api/?name=User&background=333&color=fff&size=500'" 
                             class="w-full aspect-video object-cover rounded-[2rem] shadow-2xl">
                        
                        <div class="flex gap-4">
                            <div class="flex-1 glass-card p-6 rounded-3xl text-center">
                                <p class="text-[10px] font-bold text-gray-500 uppercase">National Rank</p>
                                <p class="text-2xl font-black">#04</p>
                            </div>
                            <div class="flex-1 glass-card p-6 rounded-3xl text-center">
                                <p class="text-[10px] font-bold text-gray-500 uppercase">Followers</p>
                                <p class="text-2xl font-black">2.4M</p>
                            </div>
                        </div>
                    </div>
                    <div class="space-y-6">
                        <div>
                            <h1 id="m_name" class="text-5xl font-black mb-2"></h1>
                            <span id="m_party" class="bg-indigo-600 px-4 py-1.5 rounded-xl text-xs font-bold uppercase tracking-widest"></span>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="p-4 bg-white/5 rounded-2xl border border-white/5">
                                <p class="text-[10px] text-gray-500 uppercase mb-1">Jurisdiction</p>
                                <p id="m_const" class="font-bold"></p>
                            </div>
                            <div class="p-4 bg-white/5 rounded-2xl border border-white/5">
                                <p class="text-[10px] text-gray-500 uppercase mb-1">Approval Rating</p>
                                <p id="m_score" class="font-bold text-emerald-400"></p>
                            </div>
                        </div>
                        <p class="text-gray-400 leading-relaxed text-sm">This leader is currently serving in high office. Their sentiment analysis is calculated based on recent public rallies, policy implementation, and verified social media engagement indices.</p>
                        <div class="flex gap-4 pt-6">
                            <button onclick="window.print()" class="flex-1 bg-white text-indigo-950 py-4 rounded-2xl font-black hover:bg-gray-200 transition shadow-lg shadow-white/10">
                                <i class="fas fa-print mr-2"></i> EXPORT DATA
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });

        function openModal(data) {
            document.getElementById('m_image').src = data.image_url;
            document.getElementById('m_name').innerText = data.name;
            document.getElementById('m_party').innerText = data.party;
            document.getElementById('m_const').innerText = data.constituency;
            document.getElementById('m_score').innerText = data.sentiment_score + '% Approval';
            document.getElementById('leaderModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('leaderModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    </script>
</body>
</html>