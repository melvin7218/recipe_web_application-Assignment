<?php
session_start();
include("DB.php"); // Your MySQLi connection in $con

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $user_email = trim($_POST['user_email']);

    if (!empty($user_email)) {
        $query = "SELECT * FROM user WHERE email = ?";
        $stmt = $con->prepare($query);

        if (!$stmt) {
            die("Prepare failed: " . $con->error);
        }

        $stmt->bind_param("s", $user_email);
        $stmt->execute();
        $result = $stmt->get_result();
		if ($result && $result->num_rows == 1) {
			$user = $result->fetch_assoc();
			$_SESSION['email'] = $user['email'];
			$_SESSION['name'] = $user['name'];
			header("Location: send.php");
			exit();
		}
		
		// Multiple users found (after selection)
		if (isset($_POST['selected_user'])) {
			$selected_user_id = $_POST['selected_user'];
			$query = "SELECT * FROM user WHERE ID = ?";
			$stmt = $con->prepare($query);
			$stmt->bind_param("i", $selected_user_id);
			$stmt->execute();
			$result = $stmt->get_result();
		
			if ($user = $result->fetch_assoc()) {
				$_SESSION['email'] = $user['email'];
				$_SESSION['name'] = $user['name'];
				header("Location: send.php");
				exit();
			}
		}
        if ($result && $result->num_rows > 0) {
            if ($result->num_rows == 1) {
                $user = $result->fetch_assoc();
                $_SESSION['email'] = $user['email'];
$_SESSION['name'] = $user['name'];  // ensure your DB has 'name' column


                echo "<script>alert('Account Found. Redirecting...');</script>";
                header("Location: send.php");
                exit();
            } else {
                // Multiple accounts found
                $_SESSION['multi_users'] = $result->fetch_all(MYSQLI_ASSOC);
            }
        } else {
            echo "<script>alert('Email not found.');</script>";
        }

        $stmt->close();
    }

	
}

// Handling selected user when multiple found
if (isset($_POST['selected_user'])) {
    $selected_user_id = $_POST['selected_user'];
    $query = "SELECT * FROM user WHERE ID = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("i", $selected_user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($user = $result->fetch_assoc()) {
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
		$_SESSION['user_id'] = $user['ID'];
        header("Location: send.php");
        exit();
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="forget.css">
</head>
<body>
<div id="box">
    <?php if (!empty($_SESSION['multi_users'])): ?>
        <form method="POST">
            <div id="hea">Select Your Account<br><br></div>
            <div class="content">
                <select name="selected_user" required class="center-select">
                    <option value="" disabled selected>Select Account</option>
                    <?php foreach ($_SESSION['multi_users'] as $user): ?>
                        <option value="<?= htmlspecialchars($user['ID']) ?>">
                            <?= htmlspecialchars($user['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select><br><br>
                <button class="button center-button" type="submit">Continue</button>
            </div>
        </form>
        <?php unset($_SESSION['multi_users']); ?>
            
        <?php else: ?>
            <form method="POST">
    <div id="hea">Forgot Password<br><br></div>
    <div class="content">
        <input id="text" type="email" name="user_email" placeholder="Enter your email" required><br><br>
        <div class="button-wrapper">
            <button class="button center-button" type="submit">Verify</button>
        </div>
    </div>
</form>
        <?php endif; ?>
    </div>
</body>
</html>