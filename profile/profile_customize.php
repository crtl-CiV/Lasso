<?php
// profile_customize.php
// Add your database/session logic here later.

$user = [
    'name' => 'Juan Dela Cruz',
    'address' => 'Cebu City, Philippines',
    'student_number' => '2026-12345',
    'profile_picture' => '',
    'cover_photo' => ''
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customize Profile</title>

    <!-- External CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="page">

    <div class="page-title">
        <h1>Customize Profile</h1>
        <p>Update your profile information and photos.</p>
    </div>


    <!-- PROFILE PREVIEW -->
    <div class="profile-card">

        <div
            class="cover"
            id="coverPreview"
            <?php if (!empty($user['cover_photo'])): ?>
                style="background-image: url('<?php echo htmlspecialchars($user['cover_photo']); ?>');"
            <?php endif; ?>
        >

            <div class="profile-picture-wrapper">

                <?php if (!empty($user['profile_picture'])): ?>

                    <img
                        src="<?php echo htmlspecialchars($user['profile_picture']); ?>"
                        class="profile-picture"
                        id="profilePreview"
                        alt="Profile Picture"
                    >

                <?php else: ?>

                    <div class="profile-picture default-profile" id="profilePreview">
                        <span>👤</span>
                    </div>

                <?php endif; ?>

            </div>

        </div>


        <div class="profile-info">

            <div class="profile-name" id="namePreview">
                <?php echo htmlspecialchars($user['name']); ?>
            </div>

            <div class="profile-details">

                <div class="profile-detail">
                    <span class="detail-icon">📍</span>
                    <span id="addressPreview">
                        <?php echo htmlspecialchars($user['address']); ?>
                    </span>
                </div>

                <div class="profile-detail">
                    <span class="detail-icon">🎓</span>
                    <span id="studentNumberPreview">
                        <?php echo htmlspecialchars($user['student_number']); ?>
                    </span>
                </div>

            </div>

        </div>

    </div>


    <!-- CUSTOMIZATION FORM -->
    <div class="customize-card">

        <h2>Edit Profile</h2>

        <form
            action="profile_customize.php"
            method="POST"
            enctype="multipart/form-data"
        >

            <!-- Profile Picture -->
            <div class="form-group">

                <label for="profile_picture">
                    Profile Picture
                </label>

                <input
                    type="file"
                    id="profile_picture"
                    name="profile_picture"
                    accept="image/*"
                >

                <p class="file-help">
                    Choose a new profile picture.
                </p>

            </div>


            <!-- Cover Photo -->
            <div class="form-group">

                <label for="cover_photo">
                    Cover Photo
                </label>

                <input
                    type="file"
                    id="cover_photo"
                    name="cover_photo"
                    accept="image/*"
                >

                <p class="file-help">
                    Choose a new cover photo.
                </p>

            </div>


            <!-- Name -->
            <div class="form-group">

                <label for="name">
                    Name
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?php echo htmlspecialchars($user['name']); ?>"
                    placeholder="Enter your name"
                    required
                >

            </div>


            <!-- Address -->
            <div class="form-group">

                <label for="address">
                    Address
                </label>

                <input
                    type="text"
                    id="address"
                    name="address"
                    value="<?php echo htmlspecialchars($user['address']); ?>"
                    placeholder="Enter your address"
                >

            </div>


            <!-- Student Number -->
            <div class="form-group">

                <label for="student_number">
                    Student Number
                </label>

                <input
                    type="text"
                    id="student_number"
                    name="student_number"
                    value="<?php echo htmlspecialchars($user['student_number']); ?>"
                    placeholder="Enter your student number"
                >

            </div>


            <!-- Buttons -->
            <div class="buttons">

                <button
                    type="button"
                    class="cancel-btn"
                    onclick="location.reload()"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="save-btn"
                >
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>


<!-- External JavaScript -->
<script src="script.js"></script>

</body>
</html>
