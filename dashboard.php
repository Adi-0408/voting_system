<?php
session_start();
include("connect.php");

// Fetch Status
$statusQuery = mysqli_query($connect, "SELECT status FROM settings WHERE id=1");
if(mysqli_num_rows($statusQuery) > 0){
    $electionStatus = mysqli_fetch_assoc($statusQuery)['status'];
} else { $electionStatus = 1; }

if(!isset($_SESSION['userdata'])){
    header("location: login.php");
}

if($_SESSION['userdata']['role'] == 2){
    header("location: login.php");
    exit(); // Stop the script here
}

$userdata = $_SESSION['userdata'];
$status = $_SESSION['status'];

$sql = mysqli_query($connect, "SELECT * FROM candidates");
$candidates = mysqli_fetch_all($sql, MYSQLI_ASSOC);

// Calculate Winner
$winner = null;
if($electionStatus == 0){ 
    $winnerQuery = mysqli_query($connect, "SELECT * FROM candidates ORDER BY votes DESC LIMIT 1");
    if(mysqli_num_rows($winnerQuery) > 0){
        $winner = mysqli_fetch_assoc($winnerQuery);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px; color: #333; }
        .header { display: flex; justify-content: space-between; align-items: center; background: white; padding: 15px 30px; border-radius: 15px; margin-bottom: 30px; }
        .btn-logout { background: #ff4b2b; color: white; padding: 10px 20px; border-radius: 20px; text-decoration: none; }
        .main-container { display: flex; gap: 30px; max-width: 1200px; margin: 0 auto; flex-wrap: wrap; }
        .profile-card { flex: 1; background: white; padding: 30px; border-radius: 20px; text-align: center; height: fit-content; min-width: 300px; }
        .candidates-section { flex: 2; display: flex; flex-direction: column; gap: 20px; }
        .candidate-card { background: white; padding: 20px; border-radius: 15px; display: flex; align-items: center; justify-content: space-between; }
        .c-photo { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid #eee; }
        .btn-vote { padding: 10px 25px; border-radius: 50px; border: none; cursor: pointer; color: white; font-weight: bold; }
        .btn-active { background: #007bff; }
        .btn-disabled { background: gray; cursor: not-allowed; }
        .winner-banner { background: gold; padding: 20px; text-align: center; border-radius: 15px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🗳️ Voting Dashboard</h1>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>

    <?php if($electionStatus == 0 && $winner): ?>
        <div class="winner-banner">
            <h1>🎉 Winner: <?php echo $winner['name']; ?></h1>
            <h3>Votes: <?php echo $winner['votes']; ?></h3>
        </div>
    <?php endif; ?>

    <div class="main-container">
        <div class="profile-card">
            <div style="font-size: 50px;">👤</div>
            <h2><?php echo $userdata['username']?></h2>
            <h3>Roll No: <?php echo $userdata['roll_no']?></h3>
            <p>PRN: <?php echo $userdata['prn']?></p>
            <p><?php echo $status == 1 ? '<b style="color:green">Voted</b>' : '<b style="color:red">Not Voted</b>'; ?></p>
        </div>

        <div class="candidates-section">
            <?php foreach($candidates as $candidate): ?>
                <div class="candidate-card">
                    <div style="display:flex; align-items:center; gap:15px;">
                        <img src="uploads/<?php echo $candidate['photo']?>" class="c-photo">
                        <div>
                            <h3><?php echo $candidate['name']?></h3>
                            <p><?php echo $candidate['party_name']?></p>
                        </div>
                    </div>
                    <form action="vote_logic.php" method="POST">
                        <input type="hidden" name="gvotes" value="<?php echo $candidate['votes'] ?>">
                        <input type="hidden" name="gid" value="<?php echo $candidate['id'] ?>">
                        <?php if($electionStatus == 0): ?>
                            <button type="button" class="btn-vote btn-disabled">Ended</button>
                        <?php elseif($_SESSION['status'] == 0): ?>
                            <button type="submit" name="votebtn" class="btn-vote btn-active">Vote</button>
                        <?php else: ?>
                            <button type="button" class="btn-vote btn-disabled">Voted</button>
                        <?php endif; ?>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>