<?php
include 'config/db.php';

$id = $_GET['id'];

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET role=? WHERE id=?");
    $stmt->bind_param("si", $role, $id);
    $stmt->execute();

    header("Location: index.php");
    exit;
}

$user = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User Role</title>
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            background:linear-gradient(135deg,#667eea,#764ba2);
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .card{
            background:white;
            width:400px;
            padding:30px;
            border-radius:18px;
            box-shadow:0 10px 30px rgba(0,0,0,0.25);
        }

        h2{
            text-align:center;
            margin-bottom:20px;
            color:#333;
        }

        .user-info{
            background:#f8f9fa;
            padding:12px;
            border-radius:10px;
            margin-bottom:20px;
            line-height:1.6;
        }

        label{
            display:block;
            margin-bottom:8px;
            font-weight:bold;
            color:#444;
        }

        select{
            width:100%;
            padding:12px;
            border:1px solid #ccc;
            border-radius:10px;
            font-size:15px;
            margin-bottom:20px;
            outline:none;
            transition:0.3s;
        }

        select:focus{
            border-color:#667eea;
            box-shadow:0 0 5px rgba(102,126,234,0.4);
        }

        .btn{
            width:100%;
            padding:12px;
            border:none;
            border-radius:10px;
            font-size:16px;
            font-weight:bold;
            cursor:pointer;
            color:white;
            background:#007bff;
            transition:0.3s;
        }

        .btn:hover{
            background:#0056b3;
        }

        .back-link{
            display:block;
            text-align:center;
            margin-top:15px;
            text-decoration:none;
            color:#667eea;
            font-weight:bold;
        }

        .back-link:hover{
            text-decoration:underline;
        }

    </style>
</head>
<body>

<div class="card">
    <h2>Update User Role</h2>

    <div class="user-info">
        <strong>Username:</strong> <?= htmlspecialchars($user['username']) ?><br>
        <strong>Email:</strong> <?= htmlspecialchars($user['email']) ?>
    </div>

    <form method="POST">
        <label>Select New Role</label>

        <select name="role">
            <option value="User" <?= $user['role']=='User' ? 'selected' : '' ?>>User</option>
            <option value="Admin" <?= $user['role']=='Admin' ? 'selected' : '' ?>>Admin</option>
        </select>

        <button class="btn">Update Role</button>
    </form>

    <a href="index.php" class="back-link">← Back to Dashboard</a>
</div>

</body>
</html>