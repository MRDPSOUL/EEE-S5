<?php 
require_once "../config/db.php"; // DB connection
include('../includes/header.php'); 
include('../includes/navbar.php');
?>


<?php
// Fetch active slides
$sql = "SELECT * FROM slider WHERE status = 1 ORDER BY created_at DESC";
$result = $conn->query($sql);
if (!$result) {
    die("SQL Error: " . $conn->error);
}
?>

<!-- HERO SECTION -->
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">

        <?php
        $active = "active"; // first slide active
        while ($row = $result->fetch_assoc()):
            $image = "uploads/" . $row['image']; // folder where images are stored
        ?>
        <div class="carousel-item <?php echo $active; ?>">
            <img src="<?php echo $image; ?>" class="d-block w-100 hero-img" alt="">
            <div class="carousel-caption d-none d-md-block">
                <h1><?php echo htmlspecialchars($row['title']); ?></h1>
                <p><?php echo htmlspecialchars($row['subtitle']); ?></p>
                <?php if (!empty($row['button_text']) && !empty($row['button_link'])): ?>
                    <a href="<?php echo htmlspecialchars($row['button_link']); ?>" class="btn btn-custom">
                        <?php echo htmlspecialchars($row['button_text']); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <?php
            $active = ""; // only first item should be active
        endwhile;
        ?>

    </div>

    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>


<!-- About Section -->
<section class="container my-5">
    <h2>About Our Association</h2>
    <p>
        The EEE Association of Kasaragod GPTC is a vibrant student-led organization dedicated
        to fostering innovation, technical skills, and teamwork among electrical engineering students.
        We organize seminars, workshops, and competitions to prepare students for industry challenges.
    </p>
</section>

<!-- Events Preview -->
<!-- Events Preview -->
<section class="container my-5">
    <h2>Upcoming Events</h2>
    <div class="row g-4">
        
        <div class="col-md-4 d-flex">
            <div class="card bg-dark text-light border-0 shadow h-100">
                <img src="../assets/images/slide1.jpg" class="card-img-top" alt="Event 1">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-warning">Technical Workshop</h5>
                    <p class="card-text flex-grow-1">Hands-on session on IoT and Embedded Systems.</p>
                    <a href="events.php" class="btn btn-custom mt-auto">Learn More</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 d-flex">
            <div class="card bg-dark text-light border-0 shadow h-100">
                <img src="../assets/images/slide2.jpg" class="card-img-top" alt="Event 2">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-warning">Industrial Visit</h5>
                    <p class="card-text flex-grow-1">Experience real-world electrical engineering applications.</p>
                    <a href="events.php" class="btn btn-custom mt-auto">Learn More</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 d-flex">
            <div class="card bg-dark text-light border-0 shadow h-100">
                <img src="../assets/images/slide3.jpg" class="card-img-top" alt="Event 3">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-warning">EEE Fest</h5>
                    <p class="card-text flex-grow-1">Annual celebration of technology, creativity, and talent.</p>
                    <a href="events.php" class="btn btn-custom mt-auto">Learn More</a>
                </div>
            </div>
        </div>

    </div>
</section>


<?php include('../includes/footer.php'); ?>
