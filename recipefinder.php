<?php
// -------- Recipe Database (Same as Python) --------
$recipes = [
    ["name"=>"Veg Biryani","ingredients"=>["rice","carrot","peas","beans","spices"],"type"=>"Veg","cuisine"=>"North Indian"],
    ["name"=>"Chicken Curry","ingredients"=>["chicken","onion","tomato","spices"],"type"=>"Non-Veg","cuisine"=>"South Indian"],
    ["name"=>"Pasta Alfredo","ingredients"=>["pasta","milk","cheese","butter"],"type"=>"Veg","cuisine"=>"Italian"],
    ["name"=>"Chicken Fried Rice","ingredients"=>["chicken","rice","soy sauce","egg","veggies"],"type"=>"Non-Veg","cuisine"=>"Chinese"],
    ["name"=>"Masala Dosa","ingredients"=>["rice","potato","onion","mustard seeds"],"type"=>"Veg","cuisine"=>"South Indian"],
    ["name"=>"Paneer Butter Masala","ingredients"=>["paneer","butter","cream","spices","tomato"],"type"=>"Veg","cuisine"=>"North Indian"],
    ["name"=>"Rajma Chawal","ingredients"=>["rajma","rice","onion","tomato","spices"],"type"=>"Veg","cuisine"=>"North Indian"],
    ["name"=>"Egg Curry","ingredients"=>["egg","onion","tomato","spices"],"type"=>"Non-Veg","cuisine"=>"South Indian"],
    ["name"=>"Hakka Noodles","ingredients"=>["noodles","capsicum","carrot","soy sauce","onion"],"type"=>"Veg","cuisine"=>"Chinese"],
    ["name"=>"Pizza Margherita","ingredients"=>["flour","cheese","tomato","yeast","olive oil"],"type"=>"Veg","cuisine"=>"Italian"],
    ["name"=>"Mutton Rogan Josh","ingredients"=>["mutton","yogurt","onion","spices"],"type"=>"Non-Veg","cuisine"=>"North Indian"],
    ["name"=>"Sambar","ingredients"=>["toor dal","tamarind","carrot","drumstick","spices"],"type"=>"Veg","cuisine"=>"South Indian"],
    ["name"=>"Butter Chicken","ingredients"=>["chicken","butter","cream","tomato","spices"],"type"=>"Non-Veg","cuisine"=>"North Indian"],
    ["name"=>"Veg Manchurian","ingredients"=>["cabbage","carrot","soy sauce","flour","spices"],"type"=>"Veg","cuisine"=>"Chinese"],
    ["name"=>"Chole Bhature","ingredients"=>["chickpeas","onion","tomato","spices","flour"],"type"=>"Veg","cuisine"=>"North Indian"]
];

$grouped = [
    "Veg" => ["South Indian"=>[], "North Indian"=>[], "Chinese"=>[], "Italian"=>[]],
    "Non-Veg" => ["South Indian"=>[], "North Indian"=>[], "Chinese"=>[], "Italian"=>[]]
];

$userIngredients = [];

if(isset($_POST['ingredients'])){
    $userIngredients = array_map('trim', explode(",", strtolower($_POST['ingredients'])));

    foreach($recipes as $r){
        foreach($r['ingredients'] as $ing){
            if(in_array($ing, $userIngredients)){
                $grouped[$r['type']][$r['cuisine']][] = $r;
                break;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Smart Recipe Finder</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{ background:#f0f8ff; }
.card{ box-shadow:0 4px 8px rgba(0,0,0,0.1); }
</style>

<script>
function openYouTube(recipe){
    window.open(
        "https://www.youtube.com/results?search_query=" +
        encodeURIComponent(recipe + " recipe"),
        "_blank"
    );
}

function speak(text){
    let msg = new SpeechSynthesisUtterance(text);
    msg.lang = "en-IN";
    msg.rate = 0.9;
    speechSynthesis.speak(msg);
}
</script>
</head>

<body>
<div class="container mt-4">

<h2 class="text-center mb-4">👩‍🍳 Smart Recipe Finder</h2>

<form method="post">
    <input type="text" name="ingredients" class="form-control"
           placeholder="Enter ingredients (comma separated)"
           required>
    <button class="btn btn-success w-100 mt-3">Find Recipes</button>
</form>

<?php if(isset($_POST['ingredients'])): ?>

<?php
$found = false;
foreach($grouped as $type=>$cuisines){
    foreach($cuisines as $items){
        if(!empty($items)) $found = true;
    }
}
?>

<?php if(!$found): ?>
    <div class="alert alert-danger mt-3">❌ No recipes found</div>
<?php endif; ?>

<?php foreach($grouped as $type=>$cuisines): ?>
    <h4 class="mt-4">🍴 <?= $type ?> Recipes</h4>

    <?php foreach($cuisines as $cuisine=>$items): ?>
        <?php if(!empty($items)): ?>
            <h5 class="mt-3">🌍 <?= $cuisine ?> Cuisine</h5>

            <?php foreach($items as $r):
                $have = array_intersect($r['ingredients'], $userIngredients);
                $need = array_diff($r['ingredients'], $userIngredients);
                $voice = "{$r['name']} is a {$r['type']} {$r['cuisine']} dish. You have ".implode(", ",$have).". You need ".implode(", ",$need).".";
            ?>
            <div class="card mb-3">
                <div class="card-body">
                    <strong>➤ <?= $r['name'] ?></strong><br>
                    ✅ You have: <?= $have ? implode(", ",$have) : "None" ?><br>
                    ➕ Add: <?= $need ? implode(", ",$need) : "Nothing" ?><br><br>

                    <button class="btn btn-danger btn-sm"
                            onclick="openYouTube('<?= $r['name'] ?>')">
                        ▶ Watch on YouTube
                    </button>

                    <button class="btn btn-primary btn-sm ms-2"
                            onclick="speak('<?= $voice ?>')">
                        🔊 Listen Info
                    </button>
                </div>
            </div>
            <?php endforeach; ?>

        <?php endif; ?>
    <?php endforeach; ?>
<?php endforeach; ?>

<?php endif; ?>

</div>
</body>
</html>
