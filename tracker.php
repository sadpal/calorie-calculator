<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meal Tracker - Calorie Calculator</title>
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
        <div class="container tracker-container">
            <h2>Daily Meal Tracker</h2>
            
            <div class="add-meal-form">
                <h3>Add Custom Meal</h3>
                <form id="addMealForm">
                    <div class="form-group">
                        <label>Food Name</label>
                        <input type="text" id="foodName" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Calories</label>
                        <input type="number" id="foodCalories" required min="0">
                    </div>
                    
                    <button type="submit" class="btn">Add Meal</button>
                </form>
            </div>
            
            <div class="meal-log">
                <h3>Today's Meals</h3>
                <div id="mealList">
                    <!-- Meals will be loaded here by JavaScript -->
                </div>
                
                <div class="total-calories">
                    <h3>Total Calories Today: <span id="totalCalories">0</span> cal</h3>
                </div>
                
                <button class="btn" onclick="clearAllMeals()" style="margin-top: 1rem; background-color: #e74c3c;">
                    Clear All Meals
                </button>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 Calorie Calculator | Developed by Aman Singh</p>
        </div>
    </footer>

    <script>
        // Load meals when page loads
        document.addEventListener('DOMContentLoaded', function() {
            loadMeals();
        });

        // Add meal form submission
        document.getElementById('addMealForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = document.getElementById('foodName').value;
            const calories = parseInt(document.getElementById('foodCalories').value);
            
            let meals = JSON.parse(localStorage.getItem('meals') || '[]');
            meals.push({
                name: name,
                calories: calories,
                date: new Date().toLocaleDateString(),
                time: new Date().toLocaleTimeString()
            });
            localStorage.setItem('meals', JSON.stringify(meals));
            
            // Clear form
            document.getElementById('foodName').value = '';
            document.getElementById('foodCalories').value = '';
            
            // Reload meals
            loadMeals();
        });

        function loadMeals() {
            let meals = JSON.parse(localStorage.getItem('meals') || '[]');
            const mealList = document.getElementById('mealList');
            const today = new Date().toLocaleDateString();
            
            // Filter today's meals
            let todayMeals = meals.filter(meal => meal.date === today);
            
            if (todayMeals.length === 0) {
                mealList.innerHTML = '<p style="text-align: center; color: #666; padding: 2rem;">No meals logged today. Start tracking your meals!</p>';
                document.getElementById('totalCalories').textContent = '0';
                return;
            }
            
            let html = '';
            let totalCal = 0;
            
            todayMeals.forEach((meal, index) => {
                totalCal += meal.calories;
                html += `
                    <div class="meal-entry">
                        <div>
                            <h4>${meal.name}</h4>
                            <small>${meal.time}</small>
                        </div>
                        <div style="display: flex; gap: 1rem; align-items: center;">
                            <span style="font-weight: bold; color: #27ae60;">${meal.calories} cal</span>
                            <button class="delete-btn" onclick="deleteMeal(${meals.indexOf(meal)})">Delete</button>
                        </div>
                    </div>
                `;
            });
            
            mealList.innerHTML = html;
            document.getElementById('totalCalories').textContent = totalCal;
        }

        function deleteMeal(index) {
            let meals = JSON.parse(localStorage.getItem('meals') || '[]');
            meals.splice(index, 1);
            localStorage.setItem('meals', JSON.stringify(meals));
            loadMeals();
        }

        function clearAllMeals() {
            if (confirm('Are you sure you want to clear all meals?')) {
                localStorage.removeItem('meals');
                loadMeals();
            }
        }
    </script>
</body>
</html>