<!DOCTYPE html>
<html lang="en">

<?php
include('indexheader.php');
?>

<body>



    <!-- Navbar Start -->
    <?php
    include('usernav.php');
    ?>
    <!-- Navbar End -->





    <!-- Video Modal Start -->
    <div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content rounded-0">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Youtube Video</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- 16:9 aspect ratio -->
                    <div class="ratio ratio-16x9">
                        <iframe class="embed-responsive-item" src="" id="video" allowfullscreen allowscriptaccess="always"
                            allow="autoplay"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Video Modal End -->


    <!-- About Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row gx-5">
                <div class="col-lg-5 mb-5 mb-lg-0" style="min-height: 500px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute w-100 h-100 rounded" src="indexstyle/img/about.jpg" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="border-start border-5 border-primary ps-5 mb-5">
                        <h6 class="text-primary text-uppercase">About Us</h6>
                        <h1 class="display-5 text-uppercase mb-0">We Keep Your Pets Happy All Time</h1>
                    </div>
                    <div class="bg-light p-4">
                        <ul class="nav nav-pills justify-content-between mb-3" id="pills-tab" role="tablist">
                            <li class="nav-item w-50" role="presentation">
                                <button class="nav-link text-uppercase w-100 active" id="pills-1-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-1" type="button" role="tab" aria-controls="pills-1"
                                    aria-selected="true">Our Mission</button>
                            </li>
                            <li class="nav-item w-50" role="presentation">
                                <button class="nav-link text-uppercase w-100" id="pills-2-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-2" type="button" role="tab" aria-controls="pills-2"
                                    aria-selected="false">Our Vission</button>
                            </li>
                        </ul>
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-1" role="tabpanel" aria-labelledby="pills-1-tab">
                                <p class="mb-0"> Our mission is to provide exceptional care for your pets through premium services, quality products, and expert advice. We strive to create a safe, loving environment where pets thrive and owners have peace of mind.</p>
                            </div>
                            <div class="tab-pane fade" id="pills-2" role="tabpanel" aria-labelledby="pills-2-tab">
                                <p class="mb-0">To become the most trusted and loved pet care destination, creating a world where every pet is healthy, happy, and treated like family.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->





    <!-- Products Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="border-start border-5 border-primary ps-5 mb-5" style="max-width: 600px;">
                <h6 class="text-primary text-uppercase">Products</h6>
                <h1 class="display-5 text-uppercase mb-0">Products For Your Best Friends</h1>
            </div>
            <div class="owl-carousel product-carousel">

                <?php
                include('connection.php');
                $sql = "SELECT pr.*,br.brandname,ca.categoryname,pt.petname,sc.subcategoryname
                          FROM tblproduct  pr join tblbrand br on pr.brand_id=br.brand_id
											 join tblcategory ca on pr.category_id = ca.category_id
                                             join tblpet pt on pr.pet_id=pt.pet_id
                                             join tblsubcategory sc on pr.subcategoryid= sc.subcategoryid";

                $result = mysqli_query($conn, $sql);
                while ($row = mysqli_fetch_array($result)) {

                ?>



                    <div class="pb-5">
                        <div class="product-item position-relative bg-light d-flex flex-column text-center">
                            <img class="indexstyle/img-fluid mb-4" style="height:300px;" src=<?php echo $row['image']; ?> alt="">
                            <h6 class="text-uppercase"><?php echo $row['productname']; ?></h6>
                            <h6 class="text-uppercase"><?php echo $row['subcategoryname']; ?>(<?php echo $row['categoryname']; ?>)</h6>
                            <h6 class="text-uppercase"><?php echo $row['brandname']; ?></h6>
                            <h6 class="text-uppercase"><?php echo $row['petname']; ?></h6>

                            <div class="btn-action d-flex justify-content-center">
                                <a class="btn btn-primary py-2 px-3" href=""><i class="bi bi-cart"></i></a>
                                <a class="btn btn-primary py-2 px-3" href=""><i class="bi bi-eye"></i></a>
                            </div>
                        </div>
                    </div>

                <?php
                }
                ?>

            </div>
            <a href="" class="btn btn-light py-md-3 px-md-5 me-3">Shop Now</a>
        </div>

    </div>
    <!-- Products End -->


    <!-- Footer Start -->
    <?php
    include('indexfooter.php');
    ?>
</body>

</html>