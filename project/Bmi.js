// script.js
document.addEventListener('DOMContentLoaded', function() {
    const calculateBtn = document.getElementById('calculate-btn');
    const heightInput = document.getElementById('height');
    const weightInput = document.getElementById('weight');
    const bmiValue = document.getElementById('bmi-value');
    const bmiCategory = document.getElementById('bmi-category');
    const dietInfo = document.getElementById('diet-info');
    
    calculateBtn.addEventListener('click', calculateBMI);
    
    function calculateBMI() {
        const height = parseFloat(heightInput.value) / 100; // convert cm to m
        const weight = parseFloat(weightInput.value);
        
        if (isNaN(height) || isNaN(weight) || height <= 0 || weight <= 0) {
            alert('Please enter valid height and weight values.');
            return;
        }
        
        const bmi = weight / (height * height);
        const roundedBMI = bmi.toFixed(1);
        
        bmiValue.textContent = roundedBMI;
        
        let category = '';
        let dietPlan = '';
        
        if (bmi < 18.5) {
            category = 'Underweight';
            dietPlan = createDietPlan('underweight', bmi);
        } else if (bmi >= 18.5 && bmi < 25) {
            category = 'Normal weight';
            dietPlan = createDietPlan('normal', bmi);
        } else if (bmi >= 25 && bmi < 30) {
            category = 'Overweight';
            dietPlan = createDietPlan('overweight', bmi);
        } else {
            category = 'Obese';
            dietPlan = createDietPlan('obese', bmi);
        }
        
        bmiCategory.textContent = category;
        dietInfo.innerHTML = dietPlan;
    }
    
    function createDietPlan(category, bmi) {
        let plan = '';
        
        switch(category) {
            case 'underweight':
                plan = `
                    <h4>Diet Plan for Weight Gain (2500-3000 calories)</h4>
                    <div class="diet-plan">
                        <p>Your BMI suggests you should focus on healthy weight gain:</p>
                        <ul>
                            <li><strong>Breakfast:</strong> Oatmeal with whole milk, bananas, and nuts (600 cal)</li>
                            <li><strong>Snack:</strong> Greek yogurt with honey and granola (300 cal)</li>
                            <li><strong>Lunch:</strong> Grilled chicken with quinoa and avocado (700 cal)</li>
                            <li><strong>Snack:</strong> Peanut butter sandwich with whole grain bread (400 cal)</li>
                            <li><strong>Dinner:</strong> Salmon with sweet potato and vegetables (600 cal)</li>
                            <li><strong>Before bed:</strong> Casein protein shake (400 cal)</li>
                        </ul>
                    </div>
                `;
                break;
                
            case 'normal':
                plan = `
                    <h4>Maintenance Diet Plan (2000-2200 calories)</h4>
                    <div class="diet-plan">
                        <p>Your BMI is in the healthy range. Maintain your weight with:</p>
                        <ul>
                            <li><strong>Breakfast:</strong> Scrambled eggs with whole grain toast (400 cal)</li>
                            <li><strong>Snack:</strong> Apple with almond butter (200 cal)</li>
                            <li><strong>Lunch:</strong> Turkey breast with brown rice and green vegetables (600 cal)</li>
                            <li><strong>Snack:</strong> Protein smoothie (300 cal)</li>
                            <li><strong>Dinner:</strong> Lean steak with roasted vegetables and quinoa (500 cal)</li>
                        </ul>
                    </div>
                `;
                break;
                
            case 'overweight':
                plan = `
                    <h4>Weight Loss Diet Plan (1500-1800 calories)</h4>
                    <div class="diet-plan">
                        <p>Your BMI suggests a focus on healthy weight loss:</p>
                        <ul>
                            <li><strong>Breakfast:</strong> Vegetable omelet with whole grain toast (350 cal)</li>
                            <li><strong>Snack:</strong> Greek yogurt with berries (150 cal)</li>
                            <li><strong>Lunch:</strong> Grilled chicken salad with light dressing (400 cal)</li>
                            <li><strong>Snack:</strong> Handful of almonds and an orange (200 cal)</li>
                            <li><strong>Dinner:</strong> Baked fish with steamed vegetables (400 cal)</li>
                        </ul>
                    </div>
                `;
                break;
                
            case 'obese':
                plan = `
                    <h4>Weight Management Diet Plan (1200-1500 calories)</h4>
                    <div class="diet-plan">
                        <p>Your BMI suggests a focus on sustainable weight management:</p>
                        <ul>
                            <li><strong>Breakfast:</strong> Protein smoothie with spinach and berries (300 cal)</li>
                            <li><strong>Snack:</strong> Cucumber slices with hummus (100 cal)</li>
                            <li><strong>Lunch:</strong> Lentil soup with a side salad (350 cal)</li>
                            <li><strong>Snack:</strong> Hard-boiled egg and carrot sticks (100 cal)</li>
                            <li><strong>Dinner:</strong> Grilled chicken with roasted vegetables (400 cal)</li>
                        </ul>
                        <p>Consult with a healthcare provider for a personalized plan.</p>
                    </div>
                `;
                break;
        }
        
        return plan;
    }
});