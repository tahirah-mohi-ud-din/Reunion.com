<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['full_name'];

// Database connection
$host = 'localhost';
$db = 'reunion';
$user = 'root';
$pass = '';
$pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Fetch user's profile
$stmt = $pdo->prepare("SELECT profile_photo, description FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch unread notifications
$notifications_stmt = $pdo->prepare("SELECT message FROM notifications WHERE user_id = ? AND is_read = FALSE");
$notifications_stmt->execute([$user_id]);
$notifications = $notifications_stmt->fetchAll(PDO::FETCH_ASSOC);

// Mark notifications as read
$mark_read_stmt = $pdo->prepare("UPDATE notifications SET is_read = TRUE WHERE user_id = ?");
$mark_read_stmt->execute([$user_id]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <h1>Welcome, <?php echo htmlspecialchars($user_name); ?>!</h1>
       

        <div class="main-content">
            <!-- Notifications Section (Left Side) -->
            <div class="notifications">
                <h2>Notifications</h2>
                <?php if ($notifications): ?>
                    <ul>
                        <?php foreach ($notifications as $notification): ?>
                            <li><?php echo htmlspecialchars($notification['message']); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p>No new notifications.</p>
                <?php endif; ?>
            </div>

            <!-- Profile Section (Right Side) -->
            <div class="profile">
            <img src="<?php echo htmlspecialchars($user['profile_photo'] ?? '/reunion/uploads/default-avatar.png'); ?>" alt="Profile Photo">

                <p><?php echo htmlspecialchars($user_name); ?></p>
                <p><?php echo htmlspecialchars($user['description'] ?? 'No description available.'); ?></p>
                <a href="profile.php">Edit Profile</a>
                <button onclick="location.href='index.html'" class="signin-btn">Home page</button>
            </div>
        </div>

        <div class="center-actions">
            <p><a href="hero.php" class="find-friends-btn">Find your friends</a></p>
            <p><a href="logout.php" class="logout-btn">Logout</a></p>
        </div>
    </div>
</body>
</html>
