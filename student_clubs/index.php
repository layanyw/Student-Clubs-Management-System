<?php
include "includes/session.php";
include "includes/db.php";
include "includes/header.php";

$clubs_result = mysqli_query($connection, "SELECT * FROM clubs ORDER BY club_id DESC LIMIT 3");
$ann_result = mysqli_query($connection, "SELECT announcements.*, clubs.club_name FROM announcements JOIN clubs ON announcements.club_id = clubs.club_id ORDER BY announcements.announcement_id DESC LIMIT 3");
?>
<h1 class="title">Welcome to Student Clubs System</h1>
<p class="description">Discover student clubs, explore activities, apply for membership, and stay updated with announcements.</p>

<div style="text-align:center; margin-bottom: 30px;">
    <a href="clubs.php" class="btn">Explore All Clubs</a>
    <a href="announcements.php" class="btn">View Announcements</a>
</div>

<h2 style="margin-bottom: 15px;">Latest Clubs</h2>
<?php if ($clubs_result && mysqli_num_rows($clubs_result) > 0) { ?>
    <div class="grid" style="margin-bottom: 30px;">
        <?php while ($club = mysqli_fetch_assoc($clubs_result)) { ?>
            <div class="card">
                <h3><?php echo htmlspecialchars($club['club_name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                <p><?php echo htmlspecialchars(substr($club['description'], 0, 100), ENT_QUOTES, 'UTF-8'); ?></p>
                <a href="details.php?id=<?php echo (int)$club['club_id']; ?>" class="btn">Details</a>
            </div>
        <?php } ?>
    </div>
<?php } else { ?>
    <p style="margin-bottom: 30px;">No clubs available yet.</p>
<?php } ?>

<h2 style="margin-bottom: 15px;">Latest Announcements</h2>
<?php if ($ann_result && mysqli_num_rows($ann_result) > 0) { ?>
    <div class="grid">
        <?php while ($ann = mysqli_fetch_assoc($ann_result)) { ?>
            <div class="card">
                <h3><?php echo htmlspecialchars($ann['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                <p><strong>Club:</strong> <?php echo htmlspecialchars($ann['club_name'], ENT_QUOTES, 'UTF-8'); ?></p>
                <p><?php echo htmlspecialchars($ann['content'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
        <?php } ?>
    </div>
<?php } else { ?>
    <p>No announcements available yet.</p>
<?php } ?>

<?php include "includes/footer.php"; ?>
