<?php
require_once 'head.php';

$servername = "localhost";
$user = "root";
$password = "";
$dbname = "uthm_merchhub";
$conn = mysqli_connect($servername, $user, $password, $dbname);
if($conn->connect_error){
    die("Connection failed".$conn->connect_error);
}

session_start();

if(!empty($_SESSION["user_id"])){
    $user_id = $_SESSION['user_id'];
}
?>

<style>
    /* Hero Section */
    .hero-title {
        font-family: "Bricolage Grotesque",serif;
        font-weight: 800;
        font-size: 3.5rem;
    }

    .hero-section{
        background-color: #D7E8FF;
        
    }

    .hero-description {
        font-weight: 400;
        color: #6c757d;
    }

    .hero-btn {
        margin-top: 0.4rem;
        padding: 0.65rem 4rem;
        color: #fff;
        background-color: #222;
        border-radius: 50px;
    }

    .hero-btn:hover {
        background-color: white;
        color: #222;
    }

    /* New This Semester */
    .new-semester-section {
        background-color: #ffffff;
    }

    .section-title {
        font-family: "Bricolage Grotesque",serif;
        font-size: 28px;
        font-weight: 800;
    }

    /* Product Card */
    .product-card {
        height: 100%;
        cursor: pointer;
    }

    /* Product Image */
    .product-image {
        background-color: #f0eeee;
        border-radius: 14px;
        aspect-ratio: 1 / 1;
        overflow: hidden;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 30px;
        transition: transform 0.3s ease;
        filter: drop-shadow(2px 2px 2px #7b7b7b9d);
    }

    .product-card:hover .product-image img {
        transform: scale(1.05);
    }

    /* Product Information */
    .product-info {
        padding-top: 10px;
    }

    .product-info h6 {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 4px;
    }


    /* Price */
    .product-price {
        font-size: 15px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 7px;
        flex-wrap: wrap;
    }

    /* View All */
    .view-all-btn {
        border: 1px solid #e5e5e5;
        padding: 10px 45px;
        font-size: 13px;
        min-width: 125px;
    }

    .view-all-btn:hover {
        background-color: #222;
        color: white;
    }

    .product-link {
        text-decoration: none;
        color: inherit;
        display: block;
    }


    /* Smaller Screens */
    @media (max-width: 576px) {
        .section-title {
            font-size: 23px;
        }

        .product-info h6 {
            font-size: 12px;
        }

        .product-price {
            font-size: 13px;
        }

        .hero-title {
            font-size: 2rem;
         }
    }


    @media (max-width: 1000px) {
        .hero-btn  {
            width: 100%;
        }
    }
</style>

<body>
    <?php include 'header.php'; ?>

    <section class="hero-section">
        <div class="container-fluid px-4 px-lg-5">
            <div class="row align-items-center">

                <!-- Left: Text -->
                <div class="col-12 col-lg-6 hero-content">

                    <!-- Desktop heading -->
                    <h1 class="hero-title desktop-title mt-4">
                        WEAR THE CAMPUS
                    </h1>


                    <p class="hero-description">
                        Hoodies, mugs, tote bags and more, made for students and staff at UTHM. Browse the full range and order online.
                    </p>

                    <a href="products.php" class="btn hero-btn rounded-pill">
                        Shop Now
                    </a>

                </div>

                <!-- Right: Product image -->
                <div class="col-12 col-lg-6">
                    <img src="images/hero-image.png"
                        alt="UTHM Campus Jacket Collection"
                        class="img-fluid">
                </div>

            </div>
        </div>
    </section>

    <!-- New This Semester Section -->
    <section class="new-semester-section py-5">
        <div class="container-fluid px-4 px-lg-5">

            <!-- Section Heading -->
            <div class="text-center mb-4">
                <h2 class="section-title">NEW ARRIVALS</h2>
            </div>

            <!-- Product Grid -->
            <div class="row g-3">

                <!-- Product 1 -->
                <?php
                    $sql = "SELECT * FROM products ORDER BY id DESC LIMIT 4";
                    $result = mysqli_query($conn, $sql);
                    if(mysqli_num_rows($result) > 0){
                        while($row = mysqli_fetch_assoc($result)){
                    ?>  
                    <div class="col-6 col-md-3">
                        <a href="product-detail.php?id=<?php echo $row['id']; ?>" class="product-link">
                            <div class="product-card">
                                <div class="product-image">
                                    <img src="images/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                                </div>

                                <div class="product-info">
                                    <h6><?php echo $row['name']; ?></h6>
                                    <div class="product-price">
                                        RM<?php echo $row['price']; ?>
                                    </div>
                                </div>
                            </div>
                        </a> 
                    </div>
                <?php 
                        }
                    } else{
                        echo '<p class="empty">No products added yet</p>';
                    }
                ?>

            </div>

            <!-- View All Button -->
            <div class="text-center mt-4">
                <a href="products.php" class="btn view-all-btn rounded-pill">
                    View All
                </a>
            </div>

        </div>
    </section>

    <?php include 'footer.php'; ?>
</body>


</html>