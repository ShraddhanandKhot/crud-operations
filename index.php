<?php 
/*$servername = "localhost";
$username = "root";
$password = "";

$conn = mysqli_connect($servername,$username,$password);
if($conn)
    {
        echo "Success" ;
        echo "<br>";

         $sql1 = "use crud_operations";
         $res = mysqli_query($conn,$sql1);

            if($res)
                {
                    echo "using ";

                }
        $sql2 = " CREATE TABLE users (id int AUTO_INCREMENT primary key,
             username varchar(200) not null, 
             email varchar(308) UNIQUE not null,
             password varchar(308) not null, 
             role ENUM('admin','user') default 'user',
             created_at TIMESTAMP default current_timestamp )
             ";
        $res1 = mysqli_query($conn,$sql2);

            if($res1)
                {
                    echo "done ";

                }
    }
*/


include 'config/db.php';

$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$search = isset($_GET['search']) ? trim($_GET['search']) : "";

$query = "SELECT * FROM users WHERE username LIKE ? OR email LIKE ? LIMIT ? OFFSET ?";
$stmt = $conn->prepare($query);

$searchTerm = "%$search%";
$stmt->bind_param("ssii", $searchTerm, $searchTerm, $limit, $offset);
$stmt->execute();
$users = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Management</title>
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial, sans-serif;
        }

        body{
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height:100vh;
            padding:40px;
        }

        .container{
            max-width:1100px;
            margin:auto;
            background:white;
            padding:30px;
            border-radius:16px;
            box-shadow:0 10px 30px rgba(0,0,0,0.2);
        }

        h1{
            text-align:center;
            margin-bottom:25px;
            color:#333;
        }

        .top-bar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;
            flex-wrap:wrap;
            gap:15px;
        }

        .btn{
            padding:10px 18px;
            border:none;
            border-radius:8px;
            text-decoration:none;
            color:white;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;
        }

        .btn-add{
            background:#28a745;
        }

        .btn-add:hover{
            background:#218838;
        }

        .search-box{
            display:flex;
            gap:10px;
        }

        .search-box input{
            padding:10px;
            width:250px;
            border:1px solid #ccc;
            border-radius:8px;
            outline:none;
        }

        .search-box button{
            background:#007bff;
        }

        .search-box button:hover{
            background:#0056b3;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
            overflow:hidden;
            border-radius:12px;
        }

        th{
            background:#343a40;
            color:white;
            padding:15px;
            text-align:left;
        }

        td{
            padding:14px;
            border-bottom:1px solid #ddd;
        }

        tr:nth-child(even){
            background:#f8f9fa;
        }

        tr:hover{
            background:#e9ecef;
        }

        .action-btn{
            padding:7px 12px;
            border-radius:6px;
            text-decoration:none;
            color:white;
            font-size:14px;
            margin-right:5px;
        }

        .edit{
            background:#ffc107;
            color:black;
        }

        .delete{
            background:#dc3545;
        }

        .edit:hover{
            background:#e0a800;
        }

        .delete:hover{
            background:#c82333;
        }

        @media(max-width:768px){
            .top-bar{
                flex-direction:column;
                align-items:stretch;
            }

            .search-box{
                width:100%;
            }

            .search-box input{
                width:100%;
            }
        }
        .pagination-box{
    margin-top:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.page-info{
    font-weight:bold;
    font-size:16px;
    color:#333;
}

.next-btn{
    padding:10px 18px;
    background:#007bff;
    color:white;
    text-decoration:none;
    border-radius:8px;
    font-weight:bold;
    transition:0.3s;
}

.next-btn:hover{
    background:#0056b3;
}

    </style>
</head>
<body>

<div class="container">
    <h1>User Management Dashboard</h1>

    <div class="top-bar">
        <a href="create.php" class="btn btn-add">+ Add User</a>

        <form method="GET" class="search-box">
            <input type="text" name="search" placeholder="Search by name/email..." 
                   value="<?= htmlspecialchars($search) ?>">
            <button class="btn">Search</button>
        </form>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>

        <?php while($row = $users->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['username'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= ucfirst($row['role']) ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>" class="action-btn edit">Edit</a>
                <a href="delete.php?id=<?= $row['id'] ?>" 
                   class="action-btn delete"
                   onclick="return confirm('Delete user?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <div class="pagination-box">
    
    <span class="page-info">
        Current Page: <?= $page ?>
       
    </span>
     <?php if($page > 1): ?>
        <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>" class="next-btn">
            <- Previous
        </a>
        
    <?php endif; ?>
    <?php if($users->num_rows == $limit): ?>
        <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>" class="next-btn">
            Next →
        </a>
        
    <?php endif; ?>

</div>
</div>

</body>
</html>