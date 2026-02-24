<?php
include 'config.php';

// Ambil data profil
$profile_query = $conn->query("SELECT * FROM profile LIMIT 1");
$profile = $profile_query->fetch_assoc();

// Ambil data skills
$skills_query = $conn->query("SELECT * FROM skills");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio | <?php echo $profile['nama']; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <nav>
        <div class="container">
            <a href="#" class="logo">Porto<span>folio.</span></a>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="admin/login.php" class="btn-admin">Admin</a></li>
            </ul>
        </div>
    </nav>

    <header id="home">
        <div class="container hero">
            <div class="hero-content">
                <h5>Halo, Saya</h5>
                <h1><?php echo $profile['nama']; ?></h1>
                <p><?php echo $profile['deskripsi']; ?></p>
                <div class="social-links">
                    <a href="<?php echo $profile['github']; ?>" target="_blank"><i class="fab fa-github"></i></a>
                    <a href="https://instagram.com/<?php echo $profile['ig']; ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="mailto:<?php echo $profile['email']; ?>"><i class="fas fa-envelope"></i></a>
                </div>
                <a href="#contact" class="cta-btn">Hubungi Saya</a>
            </div>
        </div>
    </header>

    <section id="about">
        <div class="container">
            <h2 class="section-title">Tentang Saya</h2>
            <div class="about-card">
                <p>Saya adalah seorang siswa Rekayasa Perangkat Lunak di SMK 2 Surakarta yang berfokus pada pengembangan web. Saya memiliki minat besar dalam menciptakan solusi digital yang kreatif dan fungsional.</p>
            </div>
        </div>
    </section>

    <section id="skills">
        <div class="container">
            <h2 class="section-title">Keahlian</h2>
            <div class="skills-grid">
                <?php while($skill = $skills_query->fetch_assoc()): ?>
                <div class="skill-item">
                    <span><?php echo $skill['nama_skill']; ?></span>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <footer id="contact">
        <div class="container">
            <h2 class="section-title">Kontak</h2>
            <div class="contact-info">
                <div class="info-item">
                    <i class="fas fa-phone"></i>
                    <p><?php echo $profile['no_hp']; ?></p>
                </div>
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <p><?php echo $profile['email']; ?></p>
                </div>
                <div class="info-item">
                    <i class="fab fa-instagram"></i>
                    <p>@<?php echo $profile['ig']; ?></p>
                </div>
            </div>
            <p class="copyright">&copy; 2026 <?php echo $profile['nama']; ?>. All rights reserved.</p>
        </div>
    </footer>

    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>