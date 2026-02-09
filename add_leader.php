<?php 
include 'config.php'; 

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $party = $_POST['party'];
    $designation = $_POST['designation'];
    $constituency = $_POST['constituency'];
    $sentiment = $_POST['sentiment'];
    $image = $_POST['image'];

    $insert = "INSERT INTO leaders (name, party, designation, constituency, sentiment_score, image_url) 
               VALUES ('$name', '$party', '$designation', '$constituency', '$sentiment', '$image')";
    
    if(mysqli_query($conn, $insert)){
        echo "<script>alert('Leader Added Successfully!'); window.location.href='admin.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Leader | Bharat Leaders</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#020617] text-white flex items-center justify-center min-h-screen p-4">
    <div class="bg-gray-900 p-8 rounded-3xl border border-gray-800 w-full max-w-lg shadow-2xl">
        <h2 class="text-2xl font-bold mb-6 text-center text-orange-500">Register New Leader</h2>
        
        <form action="" method="POST" class="space-y-4">
            <div>
                <label class="text-xs text-gray-400 uppercase">Full Name</label>
                <input type="text" name="name" required class="w-full bg-gray-800 border border-gray-700 p-3 rounded-xl focus:border-orange-500 outline-none">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-xs text-gray-400 uppercase">Party</label>
                    <input type="text" name="party" required class="w-full bg-gray-800 border border-gray-700 p-3 rounded-xl focus:border-orange-500 outline-none">
                </div>
                <div>
                    <label class="text-xs text-gray-400 uppercase">Constituency</label>
                    <input type="text" name="constituency" required class="w-full bg-gray-800 border border-gray-700 p-3 rounded-xl focus:border-orange-500 outline-none">
                </div>
            </div>
            <div>
                <label class="text-xs text-gray-400 uppercase">Designation (e.g. PM, CM, MP)</label>
                <input type="text" name="designation" required class="w-full bg-gray-800 border border-gray-700 p-3 rounded-xl focus:border-orange-500 outline-none">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-xs text-gray-400 uppercase">Sentiment Score (1-100)</label>
                    <input type="number" name="sentiment" min="1" max="100" required class="w-full bg-gray-800 border border-gray-700 p-3 rounded-xl focus:border-orange-500 outline-none">
                </div>
                <div>
                    <label class="text-xs text-gray-400 uppercase">Image URL</label>
                    <input type="text" name="image" placeholder="https://..." required class="w-full bg-gray-800 border border-gray-700 p-3 rounded-xl focus:border-orange-500 outline-none">
                </div>
            </div>
            
            <button type="submit" name="submit" class="w-full bg-orange-600 py-4 rounded-xl font-bold mt-6 hover:bg-orange-700 transform hover:scale-105 transition">
                Save Leader Data
            </button>
            <a href="admin.php" class="block text-center text-gray-500 text-sm mt-4 hover:text-white">Go Back</a>
        </form>
    </div>
</body>
</html>