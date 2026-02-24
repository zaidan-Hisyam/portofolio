<?php
session_start();
include '../config.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
}

// Ambil data profil
$profile_query = $conn->query("SELECT * FROM profile LIMIT 1");
$profile = $profile_query->fetch_assoc();

// Ambil data skills
$skills_query = $conn->query("SELECT * FROM skills");

// Proses Update Profil
if (isset($_POST['update_profile'])) {
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];
    $ig = $_POST['ig'];
    $github = $_POST['github'];

    $conn->query("UPDATE profile SET nama='$nama', deskripsi='$deskripsi', email='$email', no_hp='$no_hp', ig='$ig', github='$github' WHERE id=1");
    header('Location: dashboard.php?msg=Profil diperbarui');
}

// Proses Tambah Skill
if (isset($_POST['add_skill'])) {
    $nama_skill = $_POST['nama_skill'];
    $conn->query("INSERT INTO skills (nama_skill) VALUES ('$nama_skill')");
    header('Location: dashboard.php?msg=Skill ditambahkan');
}

// Proses Hapus Skill
if (isset($_GET['delete_skill'])) {
    $id = $_GET['delete_skill'];
    $conn->query("DELETE FROM skills WHERE id=$id");
    header('Location: dashboard.php?msg=Skill dihapus');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body { background: #f3f4f6; padding-top: 20px; }
        .dashboard-container { max-width: 900px; margin: 0 auto; padding: 20px; }
        .card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .header-admin { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .logout-btn { background: #ef4444; color: white; padding: 8px 15px; border-radius: 8px; text-decoration: none; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--dark); }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 8px; font-family: inherit; }
        .btn-save { background: var(--primary); color: white; border: none; padding: 12px 25px; border-radius: 8px; cursor: pointer; font-weight: 600; }
        .skill-list { list-style: none; margin-top: 20px; }
        .skill-item-admin { display: flex; justify-content: space-between; background: #f9fafb; padding: 10px 15px; border-radius: 8px; margin-bottom: 10px; border: 1px solid #eee; }
        .btn-delete { color: #ef4444; text-decoration: none; font-weight: 600; }
        .alert { background: #dcfce7; color: #166534; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="header-admin">
            <h1>Admin Dashboard</h1>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <div class="alert"><?php echo $_GET['msg']; ?></div>
        <?php endif; ?>

        <div class="card">
            <h3>Edit Profil</h3>
            <form method="POST">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" value="<?php echo $profile['nama']; ?>" required>
                
                <label>Deskripsi / Status</label>
                <textarea name="deskripsi" rows="3" required><?php echo $profile['deskripsi']; ?></textarea>
                
                <label>Email</label>
                <input type="email" name="email" value="<?php echo $profile['email']; ?>" required>
                
                <label>No HP</label>
                <input type="text" name="no_hp" value="<?php echo $profile['no_hp']; ?>" required>
                
                <label>Instagram Username (tanpa @)</label>
                <input type="text" name="ig" value="<?php echo $profile['ig']; ?>" required>
                
                <label>GitHub URL</label>
                <input type="url" name="github" value="<?php echo $profile['github']; ?>" required>
                
                <button type="submit" name="update_profile" class="btn-save">Simpan Perubahan</button>
            </form>
        </div>

        <div class="card">
            <h3>Kelola Keahlian (Skills)</h3>
            <form method="POST" style="display: flex; gap: 10px; margin-bottom: 20px;">
                <input type="text" name="nama_skill" placeholder="Nama Skill Baru" required style="margin-bottom: 0;">
                <button type="submit" name="add_skill" class="btn-save" style="padding: 10px 20px;">Tambah</button>
            </form>

            <ul class="skill-list">
                <?php while($skill = $skills_query->fetch_assoc()): ?>
                <li class="skill-item-admin">
                    <?php echo $skill['nama_skill']; ?>
                    <a href="?delete_skill=<?php echo $skill['id']; ?>" class="btn-delete" onclick="return confirm('Hapus skill ini?')">Hapus</a>
                </li>
                <?php endwhile; ?>
            </ul>
        </div>
        
        <p style="text-align: center;"><a href="../index.php" style="color: var(--primary); text-decoration: none;">← Lihat Website</a></p>
    </div>
</body>
</html>