<?php
// Simple food database (you can expand this or use API later)
$foods = [
    ['name' => 'Apple', 'calories' => 52, 'protein' => 0.3, 'carbs' => 14, 'fat' => 0.2],
    ['name' => 'Banana', 'calories' => 89, 'protein' => 1.1, 'carbs' => 23, 'fat' => 0.3],
    ['name' => 'Rice (100g)', 'calories' => 130, 'protein' => 2.7, 'carbs' => 28, 'fat' => 0.3],
    ['name' => 'Chicken Breast (100g)', 'calories' => 165, 'protein' => 31, 'carbs' => 0, 'fat' => 3.6],
    ['name' => 'Egg (1 large)', 'calories' => 72, 'protein' => 6.3, 'carbs' => 0.4, 'fat' => 4.8],
    ['name' => 'Milk (1 cup)', 'calories' => 149, 'protein' => 7.7, 'carbs' => 11.7, 'fat' => 7.9],
    ['name' => 'Bread (1 slice)', 'calories' => 79, 'protein' => 2.7, 'carbs' => 15, 'fat' => 1],
    ['name' => 'Potato (100g)', 'calories' => 77, 'protein' => 2, 'carbs' => 17, 'fat' => 0.1],
    ['name' => 'Paneer (100g)', 'calories' => 265, 'protein' => 18, 'carbs' => 3.5, 'fat' => 20],
    ['name' => 'Dal (1 cup)', 'calories' => 115, 'protein' => 9, 'carbs' => 20, 'fat' => 0.4],
    ['name' => 'Roti (1 piece)', 'calories' => 71, 'protein' => 3, 'carbs' => 15, 'fat' => 0.4],
    ['name' => 'Yogurt (1 cup)', 'calories' => 149, 'protein' => 8.5, 'carbs' => 11.4, 'fat' => 8],
    ['name' => 'Almonds (10 nuts)', 'calories' => 69, 'protein' => 2.5, 'carbs' => 2.5, 'fat' => 6],
    ['name' => 'Orange', 'calories' => 47, 'protein' => 0.9, 'carbs' => 12, 'fat' => 0.1],
    ['name' => 'Fish (100g)', 'calories' => 206, 'protein' => 22, 'carbs' => 0, 'fat' => 12],
];

$search_results = [];
$search_query = '';

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_query = $_GET['search'];
    $search_lower = strtolower($search_query);
    
    foreach ($foods as $food) {
        if (strpos(strtolower($food['name']), $search_lower) !== false) {
            $search_results[] = $food;
        }
    }
} else {
    $search_results = $foods;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Search - Calorie Calculator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h1 class="logo">🍎 Calorie Tracker</h1>
            <ul class="nav-links">
                <li><a href="index.html">Home</a></li>
                <li><a href="calculator.php">Calculator</a></li>
                <li><a href="food-search.php">Food Search</a></li>
                <li><a href="tracker.php">Meal Tracker</a></li>
            </ul>
        </div>
    </nav>

    <section class="calc-section">
        <div class="container food-search-container">
            <h2>Search Food Items</h2>
            
            <div class="search-box">
                <form method="GET" action="" style="display: flex; width: 100%; gap: 1rem;">
                    <input type="text" name="search" placeholder="Search for food items..." 
                           value="<?php echo htmlspecialchars($search_query); ?>">
                    <button type="submit" class="btn">Search</button>
                </form>
            </div>
            
            <div class="food-list">
                <?php if (empty($search_results)): ?>
                    <div style="padding: 2rem; text-align: center; color: #666;">
                        No food items found. Try a different search term.
                    </div>
                <?php else: ?>
                    <?php foreach ($search_results as $food): ?>
                    <div class="food-item">
                        <div class="food-info">
                            <h4><?php echo $food['name']; ?></h4>
                            <div class="food-nutrition">
                                <span>🔥 <?php echo $food['calories']; ?> cal</span>
                                <span>💪 Protein: <?php echo $food['protein']; ?>g</span>
                                <span>🍞 Carbs: <?php echo $food['carbs']; ?>g</span>
                                <span>🥑 Fat: <?php echo $food['fat']; ?>g</span>
                            </div>
                        </div>
                        <button class="btn" onclick="addToTracker('<?php echo $food['name']; ?>', <?php echo $food['calories']; ?>)">
                            Add to Tracker
                        </button>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 Calorie Calculator | Developed by Aman Singh</p>
        </div>
    </footer>

    <script>
        function addToTracker(name, calories) {
            // Save to localStorage for tracker page
            let meals = JSON.parse(localStorage.getItem('meals') || '[]');
            meals.push({
                name: name,
                calories: calories,
                date: new Date().toLocaleDateString(),
                time: new Date().toLocaleTimeString()
            });
            localStorage.setItem('meals', JSON.stringify(meals));
            alert(name + ' added to your meal tracker!');
        }
    </script>
</body>
</html>