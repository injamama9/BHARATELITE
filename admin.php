<?php 
include 'config.php'; 

// 1. Delete Logic
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM leaders WHERE id=$id");
    header('location:admin.php');
}

// 2. Quick Photo Update Logic
if(isset($_POST['update_photo'])){
    $id = intval($_POST['leader_id']);
    $new_url = mysqli_real_escape_string($conn, $_POST['image_url']);
    mysqli_query($conn, "UPDATE leaders SET image_url='$new_url' WHERE id=$id");
    header('location:admin.php?success=1');
}

$result = mysqli_query($conn, "SELECT * FROM leaders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elite Admin | Bharat Leaders</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #020617; 
            color: #f8fafc;
        }
        .glass { 
            background: rgba(30, 41, 59, 0.4); 
            backdrop-filter: blur(12px); 
            border: 1px solid rgba(255, 255, 255, 0.05); 
        }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
    </style>
</head>
<body class="min-h-screen p-4 md:p-8">

    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-center gap-6 mb-12">
            <div>
                <h1 class="text-4xl font-black bg-gradient-to-r from-orange-500 to-indigo-400 bg-clip-text text-transparent">
                    Control Center
                </h1>
                <p class="text-slate-400 mt-1 uppercase tracking-widest text-[10px] font-bold">Manage Bharat Leaders Database</p>
            </div>
            
            <div class="flex items-center gap-4">
                <a href="index.php" class="px-6 py-3 rounded-2xl glass hover:bg-white/10 transition text-sm font-semibold flex items-center gap-2">
                    <i class="fas fa-external-link-alt text-indigo-400"></i> Live Site
                </a>
                <a href="add_leader.php" class="px-6 py-3 bg-indigo-600 rounded-2xl hover:bg-indigo-500 transition shadow-lg shadow-indigo-600/20 text-sm font-bold flex items-center gap-2">
                    <i class="fas fa-plus-circle"></i> Add New Leader
                </a>
            </div>
        </div>

        <div class="glass rounded-[2.5rem] overflow-hidden shadow-2xl border border-white/5">
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-white/5 text-slate-400 text-[11px] uppercase tracking-widest font-bold">
                            <th class="p-6">Leader Profile</th>
                            <th class="p-6">Organization</th>
                            <th class="p-6">Constituency</th>
                            <th class="p-6">Public Mood</th>
                            <th class="p-6 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <?php while($row = mysqli_fetch_assoc($result)) { 
                            $badge_color = ($row['party'] == 'BJP') ? 'bg-orange-500/10 text-orange-500' : 'bg-indigo-500/10 text-indigo-400';
                        ?>
                        <tr class="hover:bg-white/[0.02] transition-colors group">
                            <td class="p-6">
                                <div class="flex items-center gap-4">
                                    <div class="relative w-12 h-12 rounded-xl overflow-hidden border border-white/10 group-hover:border-indigo-500 transition-colors">
                                        <img src="<?= $row['image_url']; ?>" 
                                             onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($row['name']) ?>&background=random'"
                                             class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-100"><?= $row['name']; ?></p>
                                        <p class="text-xs text-slate-500"><?= $row['designation']; ?></p>
                                    </div>
                                </div>
                            </td>

                            <td class="p-6">
                                <span class="<?= $badge_color ?> px-3 py-1 rounded-lg text-[10px] font-black uppercase">
                                    <?= $row['party']; ?>
                                </span>
                            </td>

                            <td class="p-6 text-slate-400 text-sm">
                                <i class="fas fa-map-marker-alt text-[10px] mr-1"></i> <?= $row['constituency']; ?>
                            </td>

                            <td class="p-6">
                                <div class="flex items-center gap-2">
                                    <span class="text-emerald-400 font-bold"><?= $row['sentiment_score']; ?>%</span>
                                    <div class="w-16 h-1 bg-slate-800 rounded-full overflow-hidden">
                                        <div class="h-full bg-emerald-500" style="width: <?= $row['sentiment_score']; ?>%"></div>
                                    </div>
                                </div>
                            </td>

                            <td class="p-6">
                                <div class="flex justify-center gap-3">
                                    <button onclick="toggleEdit('<?= $row['id']; ?>')" class="w-10 h-10 rounded-xl bg-slate-800 text-slate-400 hover:bg-indigo-600 hover:text-white transition flex items-center justify-center shadow-lg" title="Edit Photo">
                                        <i class="fas fa-camera"></i>
                                    </button>
                                    
                                    <a href="admin.php?delete=<?= $row['id']; ?>" 
                                       onclick="return confirm('Attention: Permanently delete this leader?')"
                                       class="w-10 h-10 rounded-xl bg-slate-800 text-slate-400 hover:bg-red-600 hover:text-white transition flex items-center justify-center shadow-lg" title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                                
                                <div id="edit-form-<?= $row['id']; ?>" class="hidden mt-4 animate-fade-in">
                                    <form method="POST" class="flex flex-col gap-2 bg-slate-900 p-3 rounded-xl border border-white/10">
                                        <input type="hidden" name="leader_id" value="<?= $row['id']; ?>">
                                        <input type="text" name="image_url" value="<?= $row['image_url']; ?>" placeholder="Paste Real Photo URL..." 
                                               class="bg-black/50 border border-white/10 rounded-lg p-2 text-xs text-white focus:border-indigo-500 outline-none">
                                        <button type="submit" name="update_photo" class="bg-indigo-600 text-[10px] font-bold py-1.5 rounded-lg uppercase">Update Photo</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            
            <?php if(mysqli_num_rows($result) == 0): ?>
                <div class="p-20 text-center">
                    <i class="fas fa-folder-open text-5xl text-slate-700 mb-4"></i>
                    <p class="text-slate-500">No leaders found in database.</p>
                </div>
            <?php endif; ?>
        </div>

        <footer class="mt-12 text-center">
            <p class="text-slate-600 text-xs tracking-widest uppercase">Elite Admin Framework &copy; 2026</p>
        </footer>
    </div>

    <script>
        function toggleEdit(id) {
            const form = document.getElementById('edit-form-' + id);
            form.classList.toggle('hidden');
        }
    </script>
</body>
</html>