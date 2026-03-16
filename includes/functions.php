<?php
// includes/functions.php — v4 — naye tables ke saath

function getUserWorkouts($conn, $userId) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM workouts WHERE user_id = ? ORDER BY created_at DESC");
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

function getTodayCalories($conn, $userId) {
    $stmt = mysqli_prepare($conn, "SELECT COALESCE(SUM(calories),0) AS total FROM workouts WHERE user_id = ? AND workout_date = CURDATE()");
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    return (int)$row['total'];
}

function getUserGoals($conn, $userId) {
    $stmt = mysqli_prepare($conn, "SELECT *, ROUND((current_val / target) * 100) AS percent FROM goals WHERE user_id = ? ORDER BY created_at DESC");
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

function getTodayNutrition($conn, $userId) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM nutrition WHERE user_id = ? AND log_date = CURDATE() LIMIT 1");
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    return $row ?: ['protein' => 0, 'carbs' => 0, 'fat' => 0, 'water_cups' => 0];
}

function getUserProfile($conn, $userId) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    return $row ?: [];
}

function getLast7DaysCalories($conn, $userId) {
    $stmt = mysqli_prepare($conn, "SELECT workout_date, SUM(calories) AS total_cal FROM workouts WHERE user_id = ? GROUP BY workout_date ORDER BY workout_date DESC LIMIT 7");
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

function getWeeklySummary($conn, $userId) {
    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) as total_workouts, COALESCE(SUM(calories),0) as total_calories, COALESCE(SUM(duration),0) as total_duration FROM workouts WHERE user_id = ? AND YEARWEEK(workout_date,1) = YEARWEEK(CURDATE(),1)");
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    return $row ?: ['total_workouts' => 0, 'total_calories' => 0, 'total_duration' => 0];
}

// ============================================================
// STREAK — user_streaks table se
// ============================================================
function calculateStreak($conn, $userId) {
    // Workouts se distinct dates nikalo
    $stmt = mysqli_prepare($conn, "SELECT DISTINCT workout_date FROM workouts WHERE user_id = ? ORDER BY workout_date DESC LIMIT 365");
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    mysqli_stmt_execute($stmt);
    $dates = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

    if (empty($dates)) {
        updateStreak($conn, $userId, 0);
        return 0;
    }

    $streak = 0;
    $check  = new DateTime('today');

    foreach ($dates as $row) {
        $d = new DateTime($row['workout_date']);
        if ($d->format('Y-m-d') === $check->format('Y-m-d')) {
            $streak++;
            $check->modify('-1 day');
        } else {
            break;
        }
    }

    updateStreak($conn, $userId, $streak);
    return $streak;
}

function updateStreak($conn, $userId, $streak) {
    // user_streaks table mein insert/update
    // SQL: INSERT ... ON DUPLICATE KEY UPDATE (UNIQUE user_id)
    $lastDate = $streak > 0 ? date('Y-m-d') : null;
    $stmt = mysqli_prepare($conn,
        "INSERT INTO user_streaks (user_id, current_streak, last_workout_date)
         VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE
           current_streak    = VALUES(current_streak),
           last_workout_date = VALUES(last_workout_date),
           best_streak       = IF(VALUES(current_streak) > best_streak, VALUES(current_streak), best_streak)"
    );
    mysqli_stmt_bind_param($stmt, 'iis', $userId, $streak, $lastDate);
    mysqli_stmt_execute($stmt);
}

function getBestStreak($conn, $userId) {
    $stmt = mysqli_prepare($conn, "SELECT best_streak FROM user_streaks WHERE user_id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    return (int)($row['best_streak'] ?? 0);
}

// ============================================================
// WATER LOG — water_log table se
// ============================================================
function getTodayWater($conn, $userId) {
    // SQL: water_log table se aaj ki cups
    $stmt = mysqli_prepare($conn, "SELECT COALESCE(cups, 0) as cups FROM water_log WHERE user_id = ? AND log_date = CURDATE() LIMIT 1");
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    return (int)($row['cups'] ?? 0);
}

function updateWaterCups($conn, $userId, $cups) {
    // SQL: insert or update — UNIQUE KEY (user_id, log_date)
    $stmt = mysqli_prepare($conn,
        "INSERT INTO water_log (user_id, cups, log_date)
         VALUES (?, ?, CURDATE())
         ON DUPLICATE KEY UPDATE cups = VALUES(cups)"
    );
    mysqli_stmt_bind_param($stmt, 'ii', $userId, $cups);
    return mysqli_stmt_execute($stmt);
}

// ============================================================
// BMI & QUOTES
// ============================================================
function calculateBMI($weight, $height) {
    if ($height <= 0 || $weight <= 0) return null;
    $heightM = $height / 100;
    $bmi     = round($weight / ($heightM * $heightM), 1);
    if ($bmi < 18.5)   $status = 'Underweight';
    elseif ($bmi < 25) $status = 'Normal';
    elseif ($bmi < 30) $status = 'Overweight';
    else               $status = 'Obese';
    return ['bmi' => $bmi, 'status' => $status];
}

function getMotivationalQuote() {
    $quotes = [
        ["quote" => "Kal ka pain aaj ka gain hai!", "author" => "NeonFit"],
        ["quote" => "Choti shuruat bhi shuruat hai.", "author" => "NeonFit"],
        ["quote" => "Har workout aapko strong banata hai.", "author" => "NeonFit"],
        ["quote" => "Consistency hi success hai.", "author" => "NeonFit"],
        ["quote" => "Limit sirf dimag mein hoti hai.", "author" => "NeonFit"],
        ["quote" => "Aaj ki mehnat, kal ka nateeja.", "author" => "NeonFit"],
        ["quote" => "Uthho, chalo, rukko mat!", "author" => "NeonFit"],
        ["quote" => "Har din ek naya mauka hai.", "author" => "NeonFit"],
        ["quote" => "Strong body, strong mind.", "author" => "NeonFit"],
        ["quote" => "Apni best version bano.", "author" => "NeonFit"],
    ];
    return $quotes[array_rand($quotes)];
}
?>
