<?php
include 'db.php'; // Your DB connection
$message = '';

// **Define the correct upload directory for classes**
$uploadDir = "UPLOADS/classes/";
if (!is_dir($uploadDir)) {
    // Create the directory if it doesn't exist
    mkdir($uploadDir, 0777, true);
}

// Handle form submission for adding or updating a class
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = !empty($_POST['id']) ? $_POST['id'] : null;
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $teacher_name = mysqli_real_escape_string($conn, $_POST['teacher_name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $age_range = mysqli_real_escape_string($conn, $_POST['age_range']);
    $time = mysqli_real_escape_string($conn, $_POST['time']);
    $capacity = mysqli_real_escape_string($conn, $_POST['capacity']);

    // --- Image Upload Logic ---
    $teacher_image_path = $_POST['existing_teacher_image'] ?? '';
    $class_image_path = $_POST['existing_class_image'] ?? '';

    if (isset($_FILES['teacher_image']) && $_FILES['teacher_image']['error'] == 0) {
        $newTeacherImgPath = $uploadDir . basename($_FILES['teacher_image']['name']);
        if (move_uploaded_file($_FILES['teacher_image']['tmp_name'], $newTeacherImgPath)) {
            $teacher_image_path = $newTeacherImgPath;
        }
    }

    if (isset($_FILES['class_image']) && $_FILES['class_image']['error'] == 0) {
        $newClassImgPath = $uploadDir . basename($_FILES['class_image']['name']);
        if (move_uploaded_file($_FILES['class_image']['tmp_name'], $newClassImgPath)) {
            $class_image_path = $newClassImgPath;
        }
    }

    if ($id) {
        // Update the existing class
        $stmt = $conn->prepare("UPDATE classes SET title=?, teacher_name=?, teacher_image=?, price=?, age_range=?, time=?, capacity=?, class_image=? WHERE id=?");
        $stmt->bind_param("ssssssssi", $title, $teacher_name, $teacher_image_path, $price, $age_range, $time, $capacity, $class_image_path, $id);
    } else {
        // Insert a new class
        $stmt = $conn->prepare("INSERT INTO classes (title, teacher_name, teacher_image, price, age_range, time, capacity, class_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $title, $teacher_name, $teacher_image_path, $price, $age_range, $time, $capacity, $class_image_path);
    }

    $stmt->execute();
    $stmt->close();
    
    // **THE FIX: Redirect back to the dashboard page after saving**
    header("Location: dashboard.php?page=edit-classes");
    exit(); // Always exit after a header redirect
}

// Handle delete request
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    $conn->query("DELETE FROM classes WHERE id = $delete_id");

    // **Redirect back to the dashboard page after deleting**
    header("Location: dashboard.php?page=edit-classes");
    exit();
}

// Fetch class data if an "edit_id" is present in the URL
$editClass = null;
if (isset($_GET['edit_id'])) {
    $edit_id = (int)$_GET['edit_id'];
    $res = $conn->query("SELECT * FROM classes WHERE id = $edit_id");
    if ($res->num_rows > 0) {
        $editClass = $res->fetch_assoc();
    }
}

// Fetch all classes to display in the list
$result = $conn->query("SELECT * FROM classes ORDER BY id ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Classes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .img-preview {
            width: 80px;
            height: 80px;
            object-fit: cover;
        }
    </style>
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-sm mb-5">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><?= $editClass ? "✏️ Edit Class" : "➕ Add New Class" ?></h4>
        </div>
        <div class="card-body">
            
            <form method="post" action="edit_classes.php" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $editClass['id'] ?? '' ?>">
                <input type="hidden" name="existing_teacher_image" value="<?= htmlspecialchars($editClass['teacher_image'] ?? '') ?>">
                <input type="hidden" name="existing_class_image" value="<?= htmlspecialchars($editClass['class_image'] ?? '') ?>">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Class Title:</label>
                        <input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($editClass['title'] ?? '') ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Teacher Name:</label>
                        <input type="text" name="teacher_name" class="form-control" required value="<?= htmlspecialchars($editClass['teacher_name'] ?? '') ?>">
                    </div>
                </div>
                 <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Teacher Image:</label>
                        <?php if (!empty($editClass['teacher_image'])): ?>
                            <div><img src="<?= htmlspecialchars($editClass['teacher_image']) ?>" alt="Teacher" class="img-thumbnail img-preview"></div>
                        <?php endif; ?>
                        <input type="file" name="teacher_image" class="form-control mt-2">
                    </div>
                     <div class="col-md-6 mb-3">
                        <label class="form-label">Class Image:</label>
                        <?php if (!empty($editClass['class_image'])): ?>
                            <div><img src="<?= htmlspecialchars($editClass['class_image']) ?>" alt="Class" class="img-thumbnail img-preview"></div>
                        <?php endif; ?>
                        <input type="file" name="class_image" class="form-control mt-2">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Price:</label>
                        <input type="text" name="price" class="form-control" required value="<?= htmlspecialchars($editClass['price'] ?? '') ?>">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Age Range:</label>
                        <input type="text" name="age_range" class="form-control" required value="<?= htmlspecialchars($editClass['age_range'] ?? '') ?>">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Time:</label>
                        <input type="text" name="time" class="form-control" required value="<?= htmlspecialchars($editClass['time'] ?? '') ?>">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Capacity:</label>
                        <input type="text" name="capacity" class="form-control" required value="<?= htmlspecialchars($editClass['capacity'] ?? '') ?>">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary"><?= $editClass ? "Update Class" : "Add Class" ?></button>
                 <?php if ($editClass): ?>
                    <a href="dashboard.php?page=edit-classes" class="btn btn-secondary">Cancel Edit</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card shadow-sm mt-5">
        <div class="card-header bg-secondary text-white">
            <h4 class="mb-0">🏫 All Classes</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Class</th>
                            <th>Teacher</th>
                            <th>Price</th>
                            <th>Age</th>
                            <th>Time</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($row = $result->fetch_assoc()) : ?>
                    <tr>
                        <td data-label="Class"><?= htmlspecialchars($row['title']) ?></td>
                        <td data-label="Teacher"><?= htmlspecialchars($row['teacher_name']) ?></td>
                        <td data-label="Price"><?= htmlspecialchars($row['price']) ?></td>
                        <td data-label="Age"><?= htmlspecialchars($row['age_range']) ?></td>
                        <td data-label="Time"><?= htmlspecialchars($row['time']) ?></td>
                        <td data-label="Actions">
                            <a href="dashboard.php?page=edit-classes&edit_id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="edit_classes.php?delete_id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this class?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>