<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div id="main-content">
    <?php
    if (isset($_GET['page'])) {
        $page = $_GET['page'];

        // Tambahkan inMail di sini
        $allowed_pages = ['inMail', 'outMail', 'allMail', 'inLogistic', 'outLogistic', 'inMail', 'outMail', 'formInMail', 'formOutMail', 'garbage', 'stock', 'logLogisticIn', 'logLogisticOut'];

        if (in_array($page, $allowed_pages)) {
            include "includes/$page.php";
        } else {
            echo "<h3>Halaman tidak ditemukan.</h3>";
        }
    } else {
        include 'includes/menu.php'; // default page
    }
    ?>
</div>

<?php include 'includes/footer.php'; ?>