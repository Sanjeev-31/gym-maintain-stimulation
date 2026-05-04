<?php
require "db.php"; 
session_start();
$user = $_SESSION['user'] ?? 'Guest';
if (!isset($_SESSION['welcome_shown'])) {
    echo '<script>
        alert("Session is active! Welcome ' . htmlspecialchars($user) . '!");
    </script>';
    $_SESSION['welcome_shown'] = true; 
}
if (!isset($_SESSION['user']) && isset($_COOKIE['session_id'])) {
    session_id($_COOKIE['session_id']);
    session_start();
}
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
$user = $_SESSION['user'];
$stmt = $pdo->prepare("SELECT * FROM user_data WHERE username=?");
$stmt->execute([$user]);
$userdata = $stmt->fetch();
$bmi = $userdata['bmi'] ?? "";
$result = $userdata['bmi_result'] ?? "";
$calories = $userdata['daily_calories'] ?? "";
$trainer_day = $userdata['trainer_day'] ?? "";
$trainer_name = $userdata['trainer_name'] ?? "";
$bookingMsg = "";
if (isset($_POST['calculate_bmi'])) {
    $weight = $_POST['weight'];
    $height = $_POST['height'] / 100;
    if ($weight > 0 && $height > 0) {
        $bmi = round($weight / ($height * $height), 2);
        if ($bmi < 18.5) $result = "Underweight";
        elseif ($bmi < 24.9) $result = "Normal Weight";
        elseif ($bmi < 29.9) $result = "Overweight";
        else $result = "Obese";
        $stmt = $pdo->prepare("UPDATE user_data SET bmi=?, bmi_result=? WHERE username=?");
        $stmt->execute([$bmi, $result, $user]);
    }
}
if (isset($_POST['calculate_calorie'])) {
    $age = $_POST['age'];
    $weight = $_POST['c_weight'];
    $height = $_POST['c_height'];
    if ($age && $weight && $height) {
        $calories = round((10*$weight) + (6.25*$height) - (5*$age) + 5);
        $stmt = $pdo->prepare("UPDATE user_data SET daily_calories=? WHERE username=?");
        $stmt->execute([$calories, $user]);
    }
}
$trainers = ["Monday"=>"Alex","Tuesday"=>"Mia","Wednesday"=>"Liam","Thursday"=>"Sophia","Friday"=>"Ethan"];
if (isset($_POST['book_trainer'])) {
    $day = $_POST['day'];
    $trainer = $trainers[$day] ?? "Not Available";
    $bookingMsg = "Trainer <b>$trainer</b> booked successfully for $day 💪";
    $stmt = $pdo->prepare("UPDATE user_data SET trainer_day=?, trainer_name=? WHERE username=?");
    $stmt->execute([$day, $trainer, $user]);
}
$stmt = $pdo->prepare("SELECT * FROM user_data WHERE username=?");
$stmt->execute([$user]);
$userdata = $stmt->fetch();
$bmi = $userdata['bmi'] ?? "";
$result = $userdata['bmi_result'] ?? "";
$calories = $userdata['daily_calories'] ?? "";
$trainer_day = $userdata['trainer_day'] ?? "";
$trainer_name = $userdata['trainer_name'] ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>FitZone Gym Dashboard</title>
<style>
body { font-family: Arial, sans-serif; background:#111; color:white; margin:0; }
nav { background:#000; padding:15px; display:flex; justify-content:space-between; flex-wrap: wrap; }
nav a { color:white; text-decoration:none; margin:5px; font-weight:bold; }
nav a:hover { color:#00ffcc; }
header { text-align:center; padding:40px; background:linear-gradient(to right,#000,#00ffcc); }
section { padding:30px; margin:20px; background:#1c1c1c; border-radius:10px; }
h2 { color:#00ffcc; margin-bottom:15px; }
input, select, button { padding:8px; margin:5px; border-radius:5px; border:none; }
button { background:#00ffcc; cursor:pointer; font-weight:bold; transition:0.3s; }
button:hover { background:#00e6b8; }
.workout-card { background:#1c1c1c; border-left:5px solid #00ffcc; margin-bottom:15px; border-radius:8px; overflow:hidden; }
.workout-header { padding:15px 20px; font-size:18px; font-weight:bold; cursor:pointer; display:flex; justify-content:space-between; align-items:center; background:#111; transition:0.3s; }
.workout-header:hover { background:#222; }
.day-name { color:#00ffcc; }
.focus { color:#fff; }
.toggle-indicator { font-size:14px; color:#888; transition:0.3s; }
.workout-details { display:none; padding:15px 20px; background:#222; border-top:1px solid #333; animation:fadeIn 0.3s ease-in-out; }
.workout-details ul { list-style-type:disc; padding-left:20px; line-height:1.5; }
@keyframes fadeIn { from {opacity:0;} to {opacity:1;} }
.equipment-category { margin-top:10px; }
.equipment-category ul { margin-left:20px; line-height:1.5; }
.diet-week { margin-top:10px; background:#222; padding:10px; border-radius:5px; }
</style>
<script>
function toggleWorkout(dayId){
    var elem = document.getElementById(dayId);
    var indicator = elem.previousElementSibling.querySelector(".toggle-indicator");
    if(elem.style.display === "block"){
        elem.style.display = "none";
        indicator.style.transform = "rotate(0deg)";
    } else {
        elem.style.display = "block";
        indicator.style.transform = "rotate(180deg)";
    }
}
</script>
</head>
<body>
<nav>
<div>FitZone Gym</div>
<div>
<a href="#bmi">BMI</a>
<a href="#calorie">Calories</a>
<a href="#workout">Workout</a>
<a href="#diet">Diet</a>
<a href="#trainer">Trainer</a>
<a href="#equipment">Equipment</a>
<a href="logout.php">Logout</a>
<a href="profile.php">Gym-Goer Profile</a>
</div>
</nav>
<header>
<h1>Welcome <?php echo htmlspecialchars($user); ?> 💪</h1>
<p>Transform Your Body. Transform Your Life.</p>
</header>
<section id="bmi">
<h2>BMI Calculator</h2>
<form method="POST">
<input type="number" name="weight" placeholder="Weight (kg)" required>
<input type="number" name="height" placeholder="Height (cm)" required>
<button type="submit" name="calculate_bmi">Calculate BMI</button>
</form>
<?php if($bmi!="") echo "<p>Your BMI: <b>$bmi</b> ($result)</p>"; ?>
</section>
<section id="calorie">
<h2>Daily Calorie Calculator</h2>
<form method="POST">
<input type="number" name="age" placeholder="Age" required>
<input type="number" name="c_weight" placeholder="Weight (kg)" required>
<input type="number" name="c_height" placeholder="Height (cm)" required>
<button type="submit" name="calculate_calorie">Calculate Calories</button>
</form>
<?php if($calories!="") echo "<p>Estimated Calories: <b>$calories kcal</b></p>"; ?>
</section>
<section id="workout">
<h2>Weekly Workout Plan</h2>
<?php
$enhancedWorkouts = [
    "Monday"=>["💪 Chest & Triceps", "Bench Press 4x10, Push-ups 3x15, Tricep Dips 3x12", "Duration: 60 min, Intensity: Medium"],
    "Tuesday"=>["🏋️ Back & Biceps", "Pull-ups 4x8, Deadlift 4x6, Bicep Curl 3x12", "Duration: 60 min, Intensity: Medium-High"],
    "Wednesday"=>["🏃 Cardio & Abs", "Treadmill 20 min, Cycling 20 min, Crunches 3x20", "Duration: 60 min, Intensity: Medium"],
    "Thursday"=>["🤸 Shoulders", "Shoulder Press 4x10, Lateral Raise 3x12, Front Raise 3x12", "Duration: 50 min, Intensity: Medium"],
    "Friday"=>["🦵 Leg Day", "Squats 4x10, Lunges 3x12, Leg Press 3x10", "Duration: 60 min, Intensity: High"],
    "Saturday"=>["🔥 Full Body", "Burpees 3x15, Kettlebell Swings 3x15, Mountain Climbers 3x20", "Duration: 60 min, Intensity: High"],
    "Sunday"=>["🧘 Recovery", "Stretching, Yoga Flow, Meditation", "Duration: 30-45 min, Intensity: Low"]
];
foreach($enhancedWorkouts as $day=>$data):
?>
<div class="workout-card">
    <div class="workout-header" onclick="toggleWorkout('<?php echo $day; ?>')">
        <span class="day-name"><?php echo $day; ?></span> - <span class="focus"><?php echo $data[0]; ?></span>
        <span class="toggle-indicator">▼</span>
    </div>
    <div id="<?php echo $day; ?>" class="workout-details">
        <ul>
            <li><b>Exercises:</b> <?php echo $data[1]; ?></li>
            <li><b>Duration & Intensity:</b> <?php echo $data[2]; ?></li>
        </ul>
    </div>
</div>
<?php endforeach; ?>
</section>
<section id="diet">
<h2>Diet Plan (Weekly)</h2>
<div class="diet-week"><b>Monday - Wednesday (Weight Loss)</b>
<ul><li>Oats + Eggs</li><li>Brown Rice + Grilled Chicken</li><li>Salad + Soup</li></ul>
</div>
<div class="diet-week"><b>Thursday - Friday (Muscle Gain)</b>
<ul><li>Banana + Peanut Butter</li><li>Rice + Chicken + Vegetables</li><li>Protein Shake</li></ul>
</div>
<div class="diet-week"><b>Saturday - Sunday (Recovery)</b>
<ul><li>Fruits + Yogurt</li><li>Light Meals</li><li>Hydration Focus</li></ul>
</div>
</section>
<section id="trainer">
<h2>Book Trainer</h2>
<form method="POST">
<select name="day" required>
<option value="">Select Day</option>
<?php foreach($trainers as $d=>$t) echo "<option>$d</option>"; ?>
</select>
<button type="submit" name="book_trainer">Book Trainer</button>
</form>
<?php
if($bookingMsg!="") echo "<p>$bookingMsg</p>";
if($trainer_name!="") echo "<p>Your booked trainer: <b>$trainer_name</b> for $trainer_day</p>";
?>
</section>
<section id="equipment">
<h2>Gym Equipment</h2>
<div class="equipment-category">
<b>Cardio:</b>
<ul><li>Treadmill</li><li>Cross Trainer</li></ul>
</div>
<div class="equipment-category">
<b>Strength:</b>
<ul><li>Bench Press</li><li>Dumbbells</li><li>Leg Press Machine</li></ul>
</div>
<div class="equipment-category">
<b>Flexibility:</b>
<ul><li>Yoga Mat</li><li>Resistance Bands</li></ul>
</div>
</section>
<footer>
&copy; 2025 FitZone Gym
</footer>
</body>
</html>