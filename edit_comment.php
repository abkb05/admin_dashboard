<?php
include 'db.php';

// Add Comment
if (isset($_POST['add_comment'])) {
    $client_name = $_POST['client_name'];
    $profession = $_POST['profession'];
    $comment = $_POST['comment'];

    // Upload Image
    $image = "img/default.jpg";
    if (!empty($_FILES['image']['name'])) {
        $image = "img/" . time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
    }

    mysqli_query($conn, "INSERT INTO testimonials (client_name, profession, comment, image) 
                VALUES ('$client_name','$profession','$comment','$image')");
    header("Location: dashboard.php?page=edit_comment");
    exit();
}

// Update Comment
if (isset($_POST['update_comment'])) {
    $id = $_POST['id'];
    $client_name = $_POST['client_name'];
    $profession = $_POST['profession'];
    $comment = $_POST['comment'];

    // Upload Image if New Selected
    $image_query = "";
    if (!empty($_FILES['image']['name'])) {
        $image = "img/" . time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
        $image_query = ", image='$image'";
    }

    mysqli_query($conn, "UPDATE testimonials 
                         SET client_name='$client_name', profession='$profession', comment='$comment' $image_query
                         WHERE id=$id");
    header("Location: dashboard.php?page=edit_comment");
    exit();
}

// Delete Comment
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM testimonials WHERE id=$id");
    header("Location: dashboard.php?page=edit_comment");
    exit();
}

// Fetch All Comments
$result = mysqli_query($conn, "SELECT * FROM testimonials ORDER BY id DESC");

// Fetch Single for Editing
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $editData = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM testimonials WHERE id=$id"));
}
?>

<!-- Custom CSS -->
<style>
    .comment-form {
        background: #ffffff;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }
    .comment-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 15px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        margin-bottom: 15px;
        transition: transform 0.2s ease-in-out;
    }
    .comment-card:hover { transform: translateY(-3px); }
    .comment-card img {
        width: 60px; height: 60px; object-fit: cover;
        border: 2px solid #0d6efd;
    }
    .comment-card h5 { font-size: 1rem; margin: 0; }
    .comment-card p { font-size: 0.9rem; margin: 0; color: #555; }
    .btn-danger.btn-sm { padding: 4px 10px; font-size: 0.8rem; }
    .btn-success, .btn-primary {
        border-radius: 8px; padding: 8px 18px;
    }
</style>

<h2 class="mb-4 fw-bold">✨ Manage Comments</h2>

<!-- Add / Edit Comment Form -->
<form method="POST" enctype="multipart/form-data" class="comment-form mb-4">
    <input type="hidden" name="id" value="<?= $editData['id'] ?? ''; ?>">

    <div class="row g-3">
        <div class="col-md-3">
            <input type="text" name="client_name" placeholder="Client Name" 
                   class="form-control" required
                   value="<?= $editData['client_name'] ?? ''; ?>">
        </div>
        <div class="col-md-3">
            <input type="text" name="profession" placeholder="Profession" 
                   class="form-control" required
                   value="<?= $editData['profession'] ?? ''; ?>">
        </div>
        <div class="col-md-4">
            <input type="text" name="comment" placeholder="Comment" 
                   class="form-control" required
                   value="<?= $editData['comment'] ?? ''; ?>">
        </div>
        <div class="col-md-2">
            <input type="file" name="image" class="form-control">
        </div>
    </div>

    <?php if ($editData) { ?>
        <button type="submit" name="update_comment" class="btn btn-primary mt-3">✏ Update Comment</button>
        <a href="dashboard.php?page=edit_comment" class="btn btn-secondary mt-3">Cancel</a>
    <?php } else { ?>
        <button type="submit" name="add_comment" class="btn btn-success mt-3">➕ Add Comment</button>
    <?php } ?>
</form>

<!-- Comments List -->
<?php while($row = mysqli_fetch_assoc($result)) { ?>
<div class="comment-card d-flex align-items-center">
    <img src="<?= $row['image']; ?>" class="rounded-circle me-3">
    <div>
        <h5><?= htmlspecialchars($row['client_name']); ?> 
            <small class="text-muted">(<?= htmlspecialchars($row['profession']); ?>)</small>
        </h5>
        <p><?= htmlspecialchars($row['comment']); ?></p>
    </div>

    <div class="ms-auto">
        <a href="dashboard.php?page=edit_comment&edit=<?= $row['id']; ?>" class="btn btn-primary btn-sm me-2">✏ Edit</a>
        <a href="dashboard.php?page=edit_comment&delete=<?= $row['id']; ?>" 
           class="btn btn-danger btn-sm"
           onclick="return confirm('Are you sure you want to delete this comment?');">🗑 Delete</a>
    </div>
</div>
<?php } ?>
