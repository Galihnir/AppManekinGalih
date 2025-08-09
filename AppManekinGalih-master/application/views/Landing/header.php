$data_nav = [
    ["menu" => "Beranda", "link" => base_url() . "#home"], // Mengarahkan ke #home
    ["menu" => "Tentang Kami", "link" => base_url() . "#about"], // Tautan baru
    ["menu" => "Katalog", "link" => base_url() . "#katalog"],
    ["menu" => "Step", "link" => base_url() . "#step"],
    ["menu" => "Tim", "link" => base_url() . "#team"], // Tautan baru
    ["menu" => "Kontak Kami", "link" => base_url() . "#contact"],
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3D Hair Style Studio - Virtual Barber Experience</title>
    <link rel="stylesheet" type="text/css" href="<?= base_url() ?>asset/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="<?= base_url() ?>asset/css/landing.css">
    <!-- Font Awesome for icons (optional, but good for social links) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <header>
        <nav class="container">
            <a href="<?= base_url() ?>#" class="logo" style="display: flex; align-items: center;">
    <img src="<?= base_url() ?>asset/gam/logo.png" alt="Cah Bagus" style="height: 70px;px; width:auto; margin-right:10px; object-fit:contain; display:block;">
</a>
            <ul class="nav-links">
                <?php foreach ($data_nav as $row_nav) {?>
                    <li><a href="<?= $row_nav['link'] ?>"><?= $row_nav['menu'] ?></a></li>
                <?php } ?>
            </ul>
            <a href="#contact" class="cta-button">Mulai Sekarang</a>
        </nav>
    </header>
    <!-- ...existing code... -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('a[href^="#"], a[href*="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                // Pastikan hanya link internal yang di-scroll
                const href = this.getAttribute('href');
                if (href && href.startsWith('#')) {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                } else if (href && href.includes('#')) {
                    // Untuk link seperti base_url() + "#section"
                    const id = href.split('#')[1];
                    const target = document.getElementById(id);
                    if (target) {
                        e.preventDefault();
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        });
    });
</script>
<!-- ...existing code... -->
