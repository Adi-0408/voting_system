<?php
session_start();
include("connect.php");

// Security Check
if(!isset($_SESSION['userdata']) || $_SESSION['userdata']['role'] != 2){
    header("location: login.php");
}

$statusQuery = mysqli_query($connect, "SELECT status FROM settings WHERE id=1");
if(mysqli_num_rows($statusQuery) > 0){
    $electionStatus = mysqli_fetch_assoc($statusQuery)['status']; 
} else { $electionStatus = 1; }

$candidates = mysqli_query($connect, "SELECT * FROM candidates");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; padding: 20px; background: #f4f4f4; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
        .controls { display: flex; gap: 10px; margin-bottom: 20px; }
        button { padding: 10px; cursor: pointer; color: white; border: none; border-radius: 5px; }
        .stop { background: red; } .start { background: green; } .add { background: blue; }
        input { padding: 10px; margin: 5px 0; width: 100%; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <div class="container">
        <div class="controls">
    <form action="toggle_election.php" method="POST">
        <input type="hidden" name="current_status" value="<?php echo $electionStatus; ?>">
        <?php if($electionStatus == 1): ?>
            <button type="submit" name="toggleBtn" class="stop">Stop Election</button>
        <?php else: ?>
            <button type="submit" name="toggleBtn" class="start">Start Election</button>
        <?php endif; ?>
    </form>

    <form action="reset_election.php" method="POST">
        <button type="submit" name="resetBtn" style="background: #e67e22;" onclick="return confirm('WARNING: This will delete ALL candidates and reset vote counts to 0. Are you sure?')">
            🔄 Reset Election
        </button>
    </form>
    
    <a href="logout.php"><button style="background:orange;">Logout</button></a>
    </div>

        <h3>Add Candidate</h3>
        <form action="add_candidate.php" method="POST" enctype="multipart/form-data">
            <input type="text" name="cname" placeholder="Candidate Name" required>
            <input type="text" name="cparty" placeholder="Party Name" required>
            <input type="file" name="cphoto" required>
            <button type="submit" name="addBtn" class="add">Add Candidate</button>
        </form>
        
        <h3>Current Candidates</h3>
        <?php while($row = mysqli_fetch_assoc($candidates)): ?>
            <p><?php echo $row['name']; ?> - Votes: <b><?php echo $row['votes']; ?></b></p>
            <hr>
        <?php endwhile; ?>
    </div>
</body>
</html>