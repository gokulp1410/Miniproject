<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetStore - Make Your Pets Happy</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4e54c8;
            --secondary-color: #8f94fb;
            --accent-color: #ff6b6b;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            overflow-x: hidden;
        }

        .text-primary {
            color: var(--primary-color) !important;
        }

        .bg-primary {
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color)) !important;
        }

        .btn-primary {
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            border: none;
        }

        .btn-primary:hover {
            background: linear-gradient(to right, var(--secondary-color), var(--primary-color));
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .hero-header {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1450778869180-41d0601e046e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1150&q=80');
            background-size: cover;
            background-position: center;
            height: 80vh;
            display: flex;
            align-items: center;
        }

        .service-item,
        .product-item,
        .team-item,
        .blog-item {
            transition: transform 0.3s, box-shadow 0.3s;
            border-radius: 10px;
            overflow: hidden;
        }

        .service-item:hover,
        .product-item:hover,
        .team-item:hover,
        .blog-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .bg-offer {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1583337130417-3346a1be7dee?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1064&q=80');
            background-size: cover;
            background-position: center;
        }

        .bg-testimonial {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1548199973-03cce0bbc87b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1169&q=80');
            background-size: cover;
            background-position: center;
        }

        .team-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(78, 84, 200, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .team-item:hover .team-overlay {
            opacity: 1;
        }

        .border-primary {
            border-color: var(--primary-color) !important;
        }

        .nav-pills .nav-link.active {
            background-color: var(--primary-color);
        }

        .pricing-plan .card {
            transition: transform 0.3s;
        }

        .pricing-plan .card:hover {
            transform: scale(1.05);
        }

        .product-carousel .owl-nav,
        .team-carousel .owl-nav,
        .testimonial-carousel .owl-nav {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        .product-carousel .owl-nav button,
        .team-carousel .owl-nav button,
        .testimonial-carousel .owl-nav button {
            background: var(--primary-color) !important;
            color: white !important;
            width: 40px;
            height: 40px;
            border-radius: 50% !important;
            margin: 0 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        footer {
            background: var(--dark-color);
            color: white;
        }

        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            margin-right: 10px;
            transition: all 0.3s;
        }

        .social-icons a:hover {
            background: var(--primary-color);
            transform: translateY(-3px);
        }
    </style>
</head>

<body>
    <!-- Topbar Start -->
    <div class="container-fluid border-bottom d-none d-lg-block bg-light">
        <div class="row gx-0">
            <div class="col-lg-4 text-center py-2">
                <div class="d-inline-flex align-items-center justify-content-center">
                    <i class="fas fa-map-marker-alt fs-4 text-primary me-3"></i>
                    <div class="text-start">
                        <h6 class="text-uppercase mb-1">Our Location</h6>
                        <span>123 Street, New York, USA</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 text-center border-start border-end py-2">
                <div class="d-inline-flex align-items-center justify-content-center">
                    <i class="fas fa-envelope-open fs-4 text-primary me-3"></i>
                    <div class="text-start">
                        <h6 class="text-uppercase mb-1">Email Us</h6>
                        <span>petparadise@gmail.com</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 text-center py-2">
                <div class="d-inline-flex align-items-center justify-content-center">
                    <i class="fas fa-phone-alt fs-4 text-primary me-3"></i>
                    <div class="text-start">
                        <h6 class="text-uppercase mb-1">Call Us</h6>
                        <span>+012 345 6789</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->

    <?php
    include('indexxnav.php');
    ?>

    <!-- Hero Start -->
    <div class="container-fluid hero-header">
        <div class="container">
            <div class="row justify-content-start">
                <div class="col-lg-8 text-center text-lg-start text-white">

                    <h1 class="text-uppercase mb-4">Make Your Pets Happy</h1>
                    <p class="fs-5 mb-4">We provide the best care, products, and services to keep your pets healthy, happy, and thriving. Your pet's well-being is our top priority.</p>

                    <div class="d-flex align-items-center justify-content-center justify-content-lg-start pt-4">

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Hero End -->

    <!-- About Start -->
    <div class="container-fluid py-5" id="about">
        <div class="container">
            <div class="row gx-5">

                <div class="col-lg-5 mb-5 mb-lg-0" style="min-height: 500px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute w-100 h-100 rounded"
                            src="indexstyle/img/about.jpg"
                            style="object-fit: cover;"
                            alt="About Us">
                    </div>
                </div>


                <div class="col-lg-7">
                    <div class="border-start border-5 border-primary ps-5 mb-5">
                        <h6 class="text-primary text-uppercase">About Us</h6>
                        <h1 class="display-5 text-uppercase mb-0">We Keep Your Pets Happy All Time</h1>
                    </div>
                    <h4 class="text-body mb-4">At PetStore, we believe pets are family. Our dedicated team provides exceptional care, premium products, and professional services to ensure your pets live their best lives.</h4>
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
                                    aria-selected="false">Our Vision</button>
                            </li>
                        </ul>
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-1" role="tabpanel" aria-labelledby="pills-1-tab">
                                <p class="mb-0">Our mission is to enhance the lives of pets and their owners by providing exceptional care, premium products, and expert guidance. We strive to create a community where every pet receives the love, attention, and quality care they deserve.</p>
                            </div>
                            <div class="tab-pane fade" id="pills-2" role="tabpanel" aria-labelledby="pills-2-tab">
                                <p class="mb-0">Our vision is to be the leading pet care destination, recognized for our commitment to animal welfare, innovation in pet services, and dedication to building lasting relationships with pets and their families in our community and beyond.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->



    <!-- Products Start -->
    <div class="container-fluid py-5" id="products">
        <div class="container">
            <div class="border-start border-5 border-primary ps-5 mb-5" style="max-width: 600px;">
                <h6 class="text-primary text-uppercase">Products</h6>
                <h1 class="display-5 text-uppercase mb-0">Products For Your Best Friends</h1>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="product-item position-relative bg-light d-flex flex-column text-center p-4">
                        <img class="img-fluid mb-4" src="https://images.unsplash.com/photo-1589924691995-400dc9ecc119?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1171&q=80" alt="Quality Pet Foods">
                        <h6 class="text-uppercase">Premium Dog Food</h6>
                        <h5 class="text-primary mb-0">₹2499</h5>
                        <div class="btn-action d-flex justify-content-center mt-3">
                            <a class="btn btn-primary py-2 px-3 me-2" href="#"><i class="fas fa-cart-plus"></i></a>
                            <a class="btn btn-primary py-2 px-3" href="#"><i class="fas fa-eye"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="product-item position-relative bg-light d-flex flex-column text-center p-4">
                        <img class="img-fluid mb-4" src="https://images.unsplash.com/photo-1559056199-641a0ac8b55e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" alt="Pet Accessories">
                        <h6 class="text-uppercase">Comfort Pet Bed</h6>
                        <h5 class="text-primary mb-0">₹3999</h5>
                        <div class="btn-action d-flex justify-content-center mt-3">
                            <a class="btn btn-primary py-2 px-3 me-2" href="#"><i class="fas fa-cart-plus"></i></a>
                            <a class="btn btn-primary py-2 px-3" href="#"><i class="fas fa-eye"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="product-item position-relative bg-light d-flex flex-column text-center p-4">
                        <img class="img-fluid mb-4" src="https://images.unsplash.com/photo-1576201836106-db1758fd1c97?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" alt="Pet Grooming">
                        <h6 class="text-uppercase">Grooming Kit</h6>
                        <h5 class="text-primary mb-0">₹2999</h5>
                        <div class="btn-action d-flex justify-content-center mt-3">
                            <a class="btn btn-primary py-2 px-3 me-2" href="#"><i class="fas fa-cart-plus"></i></a>
                            <a class="btn btn-primary py-2 px-3" href="#"><i class="fas fa-eye"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-5">
                <a href="login.php" class="btn btn-primary btn-lg py-3 px-5">View All Products</a>
            </div>
        </div>
    </div>
    <!-- Products End -->

    <!-- Offer Start -->
    <div class="container-fluid bg-offer my-5 py-5">
        <div class="container py-5">
            <div class="row gx-5 justify-content-start">
                <div class="col-lg-7">
                    <div class="border-start border-5 border-light ps-5 mb-5">
                        <h6 class="text-light text-uppercase">Special Offer</h6>
                        <h1 class="display-5 text-uppercase text-white mb-0">Save 30% on all items your first order</h1>
                    </div>
                    <p class="text-white mb-4">As a welcome gift to our new customers, we're offering an exclusive 30% discount on your first purchase. Discover our premium pet products and give your furry friends the best care they deserve.</p>
                    <a href="#" class="btn btn-light py-md-3 px-md-5 me-3">Shop Now</a>
                    <a href="#" class="btn btn-outline-light py-md-3 px-md-5">Read More</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Offer End -->

    

  

  

    <!-- Blog Start -->
    <div class="container-fluid py-5" id="blog">
        <div class="container">
            <div class="border-start border-5 border-primary ps-5 mb-5" style="max-width: 600px;">
                <h6 class="text-primary text-uppercase">Latest Articles</h6>
                <h1 class="display-5 text-uppercase mb-0">Latest Articles </h1>
            </div>
            <div class="row g-5">
                <div class="col-lg-6">
                    <div class="blog-item">
                        <div class="row g-0 bg-light overflow-hidden">
                            <div class="col-12 col-sm-5 h-100">
                                <img class="img-fluid h-100" src="https://images.unsplash.com/photo-1552053831-71594a27632d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=662&q=80" style="object-fit: cover;" alt="Blog Post">
                            </div>
                            <div class="col-12 col-sm-7 h-100 d-flex flex-column justify-content-center">
                                <div class="p-4">
                                    <div class="d-flex mb-3">
                                        <small class="me-3"><i class="fas fa-tag me-2"></i>Pet Care</small>
                                        <small><i class="fas fa-calendar-alt me-2"></i>01 Jan, 2023</small>
                                    </div>
                                    <h5 class="text-uppercase mb-3">10 Essential Tips for New Pet Owners</h5>
                                    <p>Getting a new pet is exciting! Learn the essential tips to ensure your new furry friend settles in comfortably and stays healthy.</p>
                                    <a class="text-primary text-uppercase" href="#">Read More<i class="fas fa-chevron-right ms-2"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="blog-item">
                        <div class="row g-0 bg-light overflow-hidden">
                            <div class="col-12 col-sm-5 h-100">
                                <img class="img-fluid h-100" src="https://images.unsplash.com/photo-1518717758536-85ae29035b6d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" style="object-fit: cover;" alt="Blog Post">
                            </div>
                            <div class="col-12 col-sm-7 h-100 d-flex flex-column justify-content-center">
                                <div class="p-4">
                                    <div class="d-flex mb-3">
                                        <small class="me-3"><i class="fas fa-tag me-2"></i>Pet Nutrition</small>
                                        <small><i class="fas fa-calendar-alt me-2"></i>15 Feb, 2023</small>
                                    </div>
                                    <h5 class="text-uppercase mb-3">Understanding Your Pet's Nutritional Needs</h5>
                                    <p>Proper nutrition is key to your pet's health. Discover how to choose the right food and create a balanced diet for your companion.</p>
                                    <a class="text-primary text-uppercase" href="#">Read More<i class="fas fa-chevron-right ms-2"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Blog End -->

    <!-- Footer Start -->
    <footer class="container-fluid py-5" id="contact">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-4 col-md-6">
                    <h2 class="text-primary mb-4"><i class="fas fa-paw me-2"></i>PetStore</h2>
                    <p class="mb-4">We are dedicated to providing the best care, products, and services for your beloved pets. Your pet's happiness and health are our top priorities.</p>
                    <div class="d-flex pt-2 social-icons">
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h4 class="text-uppercase mb-4">Quick Links</h4>
                    <div class="d-flex flex-column justify-content-start">
                        <a class="text-white mb-2" href="#"><i class="fas fa-angle-right me-2"></i>Home</a>
                        <a class="text-white mb-2" href="#about"><i class="fas fa-angle-right me-2"></i>About Us</a>
                        <a class="text-white mb-2" href="#products"><i class="fas fa-angle-right me-2"></i>Our Products</a>
                        <a class="text-white" href="#contact"><i class="fas fa-angle-right me-2"></i>Contact Us</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h4 class="text-uppercase mb-4">Contact Us</h4>
                    <p><i class="fas fa-map-marker-alt me-3"></i>123 Street, New York, USA</p>
                    <p><i class="fas fa-phone-alt me-3"></i>+012 345 6789</p>
                    <p><i class="fas fa-envelope me-3"></i>petparadise@gmail.com</p>
                    <h6 class="text-uppercase mt-4 mb-3">Newsletter</h6>
                    <div class="w-100">
                        <div class="input-group">
                            <input type="text" class="form-control border-light" style="padding: 25px;" placeholder="Your Email">
                            <button class="btn btn-primary text-uppercase px-3">Sign Up</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid bg-dark bg-dark text-white border-top py-4" style="border-color: rgba(256, 256, 256, .1) !important;">
            <div class="container">
                <div class="row g-5">
                    <div class="col-md-6 text-center text-md-start">
                        <p class="mb-0">&copy; <a class="text-primary" href="#">PetStore</a>. All Rights Reserved.</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <p class="mb-0">Designed by <a class="text-primary" href="#">PetStore Team</a></p>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-primary btn-lg rounded-circle back-to-top"><i class="fas fa-arrow-up"></i></a>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Back to top button
        const backToTopButton = document.querySelector('.back-to-top');

        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopButton.style.display = 'block';
            } else {
                backToTopButton.style.display = 'none';
            }
        });

        backToTopButton.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();

                const targetId = this.getAttribute('href');
                if (targetId === '#') return;

                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 70,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>

</html>