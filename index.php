<?php
// Secure session settings
ini_set('session.cookie_httponly', 1); 
ini_set('session.cookie_secure', 0);    // use 1 only if HTTPS
ini_set('session.use_only_cookies', 1);

session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cosmetics Store</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f9f9f9; margin: 0; }
        header { background: #e75480; color: #fff; padding: 20px; text-align: center; }
        .container { padding: 20px; }
        .welcome { margin-bottom: 20px; font-size: 18px; }
        .products { display: flex; gap: 20px; flex-wrap: wrap; }
        .card { background: #fff; border-radius: 8px; box-shadow: 0 0 10px #ccc; padding: 15px; width: 200px; text-align: center; }
        .card img { width: 100%; border-radius: 8px; }
        .card h3 { margin: 10px 0; font-size: 16px; }
        .card p { font-size: 14px; color: #555; }
        .logout { display: inline-block; margin-top: 20px; padding: 10px 15px; background: #444; color: #fff; border-radius: 4px; text-decoration: none; }
        .logout:hover { background: #222; }
    </style>
</head>
<body>

<header>
    <h1>Welcome to Beauty & Care Store 💄</h1>
</header>

<div class="container">
    <p class="welcome">Hello, <?php echo $_SESSION['username']; ?> 🎉 You are logged in!</p>
    
    <div class="products">
        <div class="card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTM_dKJUjtp_wr9XwLIY667uCTpBtSLNTXdiA&s" alt="Lipstick">
            <h3>Matte Lipstick</h3>
            <p>₹499</p>
        </div>
        <div class="card">
            <img src="https://www.cetaphil.com/on/demandware.static/-/Library-Sites-RefArchSharedLibrary/default/dw0dcf6caa/052409_MC_HBL_16oz-Front.PNG" alt="Face Cream">
            <h3>Glow Face Cream</h3>
            <p>₹799</p>
        </div>
        <div class="card">
            <img src="https://www.lancome.in/dw/image/v2/BJSQ_PRD/on/demandware.static/-/Sites-lancome-ng-master-catalog/default/dw6dffd126/images/pdp/00034-LAC/3605532423203_TRESOR_MIDNIGHT_ROSE%5B1%5D.jpg?sw=400&sh=632&sm=cut&q=70" alt="Perfume">
            <h3>Rose Perfume</h3>
            <p>₹999</p>
        </div>
        <div class="card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT_gjO2wwiGef2-CZqQSmIZ57Jc8cBkah9bsA&s" alt="Blossom">
            <h3>Blossom</h3>
            <p>₹526</p>
        </div>
        <div class="card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTJF5Fh4vpEVZWlaU5PcAGvbVjvSLuWbQ8DHg&s" alt="SHAEYE">
            <h3>SHAEYE</h3>
            <p>₹878</p>
        </div>
        <div class="card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQBWZt8LgoVyNG1qqPFBY-P5RDrkJSsfNkzQw&s" alt="TINT">
            <h3>TINT</h3>
            <p>₹348</p>
        </div>
    </div>

    <a class="logout" href="logout.php">Logout</a>
</div>

</body>
</html>
