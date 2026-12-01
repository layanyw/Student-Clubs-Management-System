<?php
include "includes/session.php";
include "includes/db.php";
include "includes/header.php";

$announcements = mysqli_query($connection, "SELECT announcements.*, clubs.club_name FROM announcements JOIN clubs ON announcements.club_id = clubs.club_id ORDER BY announcements.announcement_id DESC");
?>
<h2 class="title">Club Announcements</h2>

<?php if ($announcements && mysqli_num_rows($announcements) > 0) { ?>
    <?php while ($row = mysqli_fetch_assoc($announcements)) { ?>
        <div class="card" style="margin-bottom: 15px;">
            <h3><?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
            <p><strong>Club:</strong> <?php echo htmlspecialchars($row['club_name'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p><?php echo nl2br(htmlspecialchars($row['content'], ENT_QUOTES, 'UTF-8')); ?></p>
        </div>
    <?php } ?>
<?php } else { ?>
    <div class="massage">No announcements available at this time.</div>
<?php } ?>

<?php include "includes/footer.php"; ?>
