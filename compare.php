<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Compare Leaders | Bharat Leaders</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background: #020617; color: white; }
        .compare-card { background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255,255,255,0.1); border-radius: 2rem; }
        .stat-box { background: rgba(249, 115, 22, 0.1); padding: 15px; border-radius: 1rem; border-left: 4px solid #f97316; }
    </style>
</head>
<body class="p-6">

    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-black text-orange-500 uppercase tracking-widest">Leader Comparison</h1>
            <p class="text-gray-400 mt-2">Analyze performance, assets, and public sentiment side-by-side.</p>
        </div>

        <form method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12 items-end">
            <div>
                <label class="block text-xs font-bold text-gray-500 mb-2 uppercase">Select Leader 1</label>
                <select name="leader1" class="w-full bg-gray-900 border border-gray-700 p-4 rounded-2xl focus:border-orange-500 outline-none">
                    <?php 
                    $list = mysqli_query($conn, "SELECT id, name FROM leaders");
                    while($l = mysqli_fetch_assoc($list)) echo "<option value='".$l['id']."'>".$l['name']."</option>";
                    ?>
                </select>
            </div>
            <div class="text-center pb-4 hidden md:block text-2xl font-bold text-gray-700">VS</div>
            <div>
                <label class="block text-xs font-bold text-gray-500 mb-2 uppercase">Select Leader 2</label>
                <select name="leader2" class="w-full bg-gray-900 border border-gray-700 p-4 rounded-2xl focus:border-orange-500 outline-none">
                    <?php 
                    mysqli_data_seek($list, 0);
                    while($l = mysqli_fetch_assoc($list)) echo "<option value='".$l['id']."'>".$l['name']."</option>";
                    ?>
                </select>
            </div>
            <button type="submit" name="compare" class="md:col-start-2 bg-orange-600 py-4 rounded-2xl font-bold hover:bg-orange-700 transition shadow-lg shadow-orange-600/20">Compare Now</button>
        </form>

        <?php
        if(isset($_POST['compare'])){
            $id1 = $_POST['leader1'];
            $id2 = $_POST['leader2'];

            $res1 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM leaders WHERE id=$id1"));
            $res2 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM leaders WHERE id=$id2"));
        ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 animate__animated animate__fadeIn">
            
            <div class="compare-card p-8">
                <img src="<?php echo $res1['image_url']; ?>" class="w-32 h-32 rounded-full mx-auto border-4 border-orange-500 shadow-xl mb-6">
                <h2 class="text-3xl font-bold text-center"><?php echo $res1['name']; ?></h2>
                <p class="text-center text-orange-400 font-semibold mb-8"><?php echo $res1['party']; ?></p>

                <div class="space-y-4">
                    <div class="stat-box">
                        <span class="text-xs text-gray-400 block">Designation</span>
                        <span class="text-lg font-bold"><?php echo $res1['designation']; ?></span>
                    </div>
                    <div class="stat-box">
                        <span class="text-xs text-gray-400 block">Constituency</span>
                        <span class="text-lg font-bold"><?php echo $res1['constituency']; ?></span>
                    </div>
                    <div class="stat-box">
                        <span class="text-xs text-gray-400 block">Public Sentiment Score</span>
                        <span class="text-2xl font-black text-green-400"><?php echo $res1['sentiment_score']; ?>%</span>
                    </div>
                </div>
            </div>

            <div class="compare-card p-8 border-blue-500/20">
                <img src="<?php echo $res2['image_url']; ?>" class="w-32 h-32 rounded-full mx-auto border-4 border-blue-500 shadow-xl mb-6">
                <h2 class="text-3xl font-bold text-center"><?php echo $res2['name']; ?></h2>
                <p class="text-center text-blue-400 font-semibold mb-8"><?php echo $res2['party']; ?></p>

                <div class="space-y-4">
                    <div class="stat-box border-blue-500 bg-blue-500/10">
                        <span class="text-xs text-gray-400 block">Designation</span>
                        <span class="text-lg font-bold"><?php echo $res2['designation']; ?></span>
                    </div>
                    <div class="stat-box border-blue-500 bg-blue-500/10">
                        <span class="text-xs text-gray-400 block">Constituency</span>
                        <span class="text-lg font-bold"><?php echo $res2['constituency']; ?></span>
                    </div>
                    <div class="stat-box border-blue-500 bg-blue-500/10">
                        <span class="text-xs text-gray-400 block">Public Sentiment Score</span>
                        <span class="text-2xl font-black text-blue-400"><?php echo $res2['sentiment_score']; ?>%</span>
                    </div>
                </div>
            </div>

        </div>

        <?php } ?>
    </div>

    <footer class="mt-20 text-center py-10 border-t border-gray-800 text-gray-600 text-xs">
        <a href="index.php" class="text-orange-500 hover:underline">Back to Home</a> | Data Visualization Powered by BharatLeaders
    </footer>

</body>
</html>