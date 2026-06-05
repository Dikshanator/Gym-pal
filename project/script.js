document.addEventListener('DOMContentLoaded', function() {
    // DOM Elements
    const foodForm = document.getElementById('food-form');
    const foodsList = document.getElementById('foods-list');
    const totalCaloriesElement = document.getElementById('total-calories');
    const currentCaloriesElement = document.getElementById('current-calories');
    const calorieGoalElement = document.getElementById('calorie-goal');
    const progressPercentElement = document.getElementById('progress-percent');
    const caloriesRemainingElement = document.getElementById('calories-remaining');
    const updateGoalButton = document.getElementById('update-goal');
    const newGoalInput = document.getElementById('new-goal');
    const historyBody = document.getElementById('history-body');
    
    // State
    let totalCalories = 0;
    let calorieGoal = 2000;
    let foods = [];
    
    // Initialize the app
    initApp();
    
    // Initialize the application
    function initApp() {
        loadCalorieGoal();
        loadFoods();
        loadHistory();
        
        // Form submission
        foodForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const foodName = document.getElementById('food-name').value;
            const portionSize = document.getElementById('portion-size').value;
            const calories = parseInt(document.getElementById('calories').value);
            
            if (foodName && calories) {
                addFood(foodName, portionSize, calories);
            }
        });
        
        // Update goal button
        updateGoalButton.addEventListener('click', function() {
            const newGoal = parseInt(newGoalInput.value);
            if (newGoal && newGoal > 0) {
                updateCalorieGoal(newGoal);
            }
        });
    }
    
    // Load calorie goal from server
    function loadCalorieGoal() {
        fetch('get_foods.php?action=get_goal')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    calorieGoal = data.goal;
                    calorieGoalElement.textContent = calorieGoal;
                    updateProgress();
                }
            })
            .catch(error => console.error('Error loading goal:', error));
    }
    
    // Load foods from server
    function loadFoods() {
        fetch('get_foods.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    foods = data.foods;
                    renderFoods();
                    calculateTotalCalories();
                }
            })
            .catch(error => console.error('Error loading foods:', error));
    }
    
    // Load history from server
    function loadHistory() {
        fetch('get_history.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderHistory(data.history);
                }
            })
            .catch(error => console.error('Error loading history:', error));
    }
    
    // Add food to database
    function addFood(name, portion, calories) {
        const formData = new FormData();
        formData.append('food_name', name);
        formData.append('portion_size', portion);
        formData.append('calories', calories);
        
        fetch('add_food.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Reset form
                foodForm.reset();
                
                // Reload foods
                loadFoods();
            } else {
                alert('Error adding food: ' + data.message);
            }
        })
        .catch(error => console.error('Error adding food:', error));
    }
    
    // Update calorie goal
    function updateCalorieGoal(newGoal) {
        const formData = new FormData();
        formData.append('calorie_goal', newGoal);
        
        fetch('update_goal.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                calorieGoal = newGoal;
                calorieGoalElement.textContent = calorieGoal;
                newGoalInput.value = '';
                updateProgress();
            } else {
                alert('Error updating goal: ' + data.message);
            }
        })
        .catch(error => console.error('Error updating goal:', error));
    }
    
    // Render foods list
    function renderFoods() {
        foodsList.innerHTML = '';
        
        if (foods.length === 0) {
            foodsList.innerHTML = '<li class="food-item">No foods added today</li>';
            return;
        }
        
        foods.forEach(food => {
            const foodItem = document.createElement('li');
            foodItem.className = 'food-item';
            foodItem.dataset.id = food.id;
            
            const time = new Date(food.date_added).toLocaleTimeString([], { 
                hour: '2-digit', minute: '2-digit' 
            });
            
            foodItem.innerHTML = `
                <div class="food-info">
                    <div class="food-name">${food.food_name}</div>
                    <div class="food-time"><i class="far fa-clock"></i> ${time}</div>
                </div>
                <div class="food-calories">${food.calories} cal</div>
                <button class="delete-btn"><i class="fas fa-times"></i></button>
            `;
            
            // Add delete functionality
            const deleteBtn = foodItem.querySelector('.delete-btn');
            deleteBtn.addEventListener('click', function() {
                deleteFood(food.id);
            });
            
            foodsList.appendChild(foodItem);
        });
    }
    
    // Delete food from database
    function deleteFood(id) {
        if (!confirm('Are you sure you want to delete this food?')) return;
        
        const formData = new FormData();
        formData.append('food_id', id);
        
        fetch('add_food.php', {
            method: 'DELETE',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadFoods();
            } else {
                alert('Error deleting food: ' + data.message);
            }
        })
        .catch(error => console.error('Error deleting food:', error));
    }
    
    // Calculate total calories
    function calculateTotalCalories() {
        totalCalories = foods.reduce((sum, food) => sum + parseInt(food.calories), 0);
        totalCaloriesElement.textContent = `Total Calories: ${totalCalories} cal`;
        currentCaloriesElement.textContent = totalCalories;
        updateProgress();
    }
    
    // Update progress indicators
    function updateProgress() {
        const percentage = Math.min(100, (totalCalories / calorieGoal) * 100).toFixed(1);
        const remaining = Math.max(0, calorieGoal - totalCalories);
        
        progressPercentElement.textContent = `${percentage}% Complete`;
        caloriesRemainingElement.textContent = `${remaining} remaining`;
    }
    
    // Render history table
    function renderHistory(history) {
        historyBody.innerHTML = '';
        
        if (history.length === 0) {
            historyBody.innerHTML = '<tr><td colspan="4">No history available</td></tr>';
            return;
        }
        
        history.forEach(day => {
            const row = document.createElement('tr');
            
            const status = day.total_calories < day.goal ? 'Under Goal' : 
                          (day.total_calories > day.goal ? 'Over Goal' : 'Goal Met');
            
            const statusClass = day.total_calories < day.goal ? 'under' : 
                               (day.total_calories > day.goal ? 'over' : 'met');
            
            row.innerHTML = `
                <td>${day.date}</td>
                <td>${day.total_calories}</td>
                <td>${day.goal}</td>
                <td class="${statusClass}">${status}</td>
            `;
            
            historyBody.appendChild(row);
        });
    }
});