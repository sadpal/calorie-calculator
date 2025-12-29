<?php
$result = null;
$bmr = 0;
$maintenance = 0;
$loss = 0;
$gain = 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $weight = $_POST['weight'];
    $height = $_POST['height'];
    $activity = $_POST['activity'];
    
    // Mifflin-St Jeor Equation for BMR
    if ($gender == 'male') {
        $bmr = (10 * $weight) + (6.25 * $height) - (5 * $age) + 5;
    } else {
        $bmr = (10 * $weight) + (6.25 * $height) - (5 * $age) - 161;
    }
    
    // Activity multipliers
    $activity_levels = [
        'sedentary' => 1.2,
        'light' => 1.375,
        'moderate' => 1.55,
        'active' => 1.725,
        'very_active' => 1.9
    ];
    
    $maintenance = $bmr * $activity_levels[$activity];
    $loss = $maintenance - 500;  // For weight loss
    $gain = $maintenance + 500;  // For weight gain
    
    $result = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calorie Calculator</title>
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
        <div class="container">
            <div class="calc-container">
                <h2>Calculate Your Daily Calorie Needs</h2>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Age (years)</label>
                        <input type="number" name="age" required min="1" max="120">
                    </div>
                    
                    <div class="form-group">
                        <label>Gender</label>
                        <select name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Weight (kg)</label>
                        <input type="number" name="weight" required min="1" step="0.1">
                    </div>
                    
                    <div class="form-group">
                        <label>Height (cm)</label>
                        <input type="number" name="height" required min="1">
                    </div>
                    
                    <div class="form-group">
                        <label>Activity Level</label>
                        <select name="activity" required>
                            <option value="">Select Activity Level</option>
                            <option value="sedentary">Sedentary (little or no exercise)</option>
                            <option value="light">Light (exercise 1-3 days/week)</option>
                            <option value="moderate">Moderate (exercise 3-5 days/week)</option>
                            <option value="active">Active (exercise 6-7 days/week)</option>
                            <option value="very_active">Very Active (intense exercise daily)</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn">Calculate</button>
                </form>
                
                <?php if ($result): ?>
                <div class="result-box">
                    <h3>Your Daily Calorie Needs</h3>
                    <p><strong>BMR (Base Metabolic Rate):</strong></p>
                    <p class="calorie-number"><?php echo round($bmr); ?> cal</p>
                    
                    <p style="margin-top: 1.5rem;"><strong>Maintenance (to maintain weight):</strong></p>
                    <p class="calorie-number"><?php echo round($maintenance); ?> cal</p>
                    
                    <p style="margin-top: 1.5rem;"><strong>Weight Loss (lose 0.5 kg/week):</strong> <?php echo round($loss); ?> cal</p>
                    <p><strong>Weight Gain (gain 0.5 kg/week):</strong> <?php echo round($gain); ?> cal</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 Calorie Calculator | Developed by Aman Singh</p>
        </div>
    </footer>
</body>
</html>