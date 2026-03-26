@extends('layouts.app')

@section('title', 'eco-bazar')

@section('content')
    <header class="header-area">
        <div class="header-top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="header-top-left">
                            <a href="">
                                <p class="contact-info">
                                    <i class="icon fa-solid fa-location-dot"></i>
                                    Store Location:
                                    Lincoln-344,illinois,Chicago,USA
                                </p>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <div class="header-top-right">
                            <!-- Language Switcher -->
                            <div class="lang-switcher">
                                <button class="lang-btn">
                                    <img src="assets/images/language/en.png" alt="English">
                                    <span class="lang-text">English</span>
                                    <i class="fas fa-angle-down"></i>
                                </button>
                                <ul class="lang-list">
                                    <li><a href="/locale/en"><span class="flag"><img src="assets/images/language/en.png"
                                                    alt="English"> <span class="lang-text">English</span></a></li>
                                    <li><a href="/locale/fr"><span class="flag"><img src="assets/images/language/fr.png"
                                                    alt="Arabic"> <span class="lang-text">Arabic</span></a></li>
                                    <li><a href="/locale/es"><span class="flag"><img src="assets/images/language/fr-1.png"
                                                    alt="india"> <span class="lang-text">Spanish</span></a></li>
                                </ul>
                            </div>

                            <!-- Currency Switcher -->
                            <div class="currency-switcher">
                                <button class="currency-btn">
                                    <i class="fas fa-dollar-sign"></i>
                                    <span class="currency-text">USD</span>
                                    <i class="fas fa-angle-down"></i>
                                </button>
                                <ul class="currency-list">
                                    <li><a href="#" data-currency="USD"><i class="fas fa-dollar-sign"></i> USD</a></li>
                                    <li><a href="#" data-currency="EUR"><i class="fas fa-euro-sign"></i> EUR</a></li>
                                    <li><a href="#" data-currency="GBP"><i class="fas fa-pound-sign"></i> GBP</a></li>
                                </ul>
                            </div>
                            <span class="divider">|</span>
                            <!-- Sign In / Sign Up Buttons -->
                            <div class="auth-buttons">
                                <a href="{{ route('Userlogin') }}" class="btn btn-signin">Log In</a>
                                <span class="divider">/</span>
                                <a href="{{ route('UserRegister') }}" class="btn btn-signup">Register</a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="header-middle">
            <div class="container">
                <div class="header-middle-wrap">
                    <div class="brand-area">
                        <a href="" class="brand-logo">
                            <img class="brand-image" src="logo.svg" alt="">
                        </a>
                    </div>

                    <div class="search-area">
                        <form action="#" method="get">
                            <div class="search-wrap">
                                <div class="form-group">
                                    <i class="fa-solid fa-magnifying-glass search-icon"></i>
                                    <input type="text" class="form-control" id="search" name="search"
                                        placeholder="Search Here" />
                                    <button type="submit" class="search-btn">Search</button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="header-right">
                        <div class="wishlist single-btn">
                            <a href="wishlist.html" class="wishlist-btn header-btn">
                                <div class="btn-left">
                                    <i class="btn-icon bi-heart"></i>
                                    <span class="count wishListCuntFromController">10</span>
                                </div>
                                <div class="btn-right">
                                    <span class="btn-text">Wishlist</span>
                                    <span class="item-count wishListCuntFromController">0
                                        items</span>
                                </div>
                            </a>
                        </div>

                        <div class="cart single-btn">
                            <a data-bs-toggle="offcanvas" href="#cartOffcanvasSidebar" role="button"
                                aria-controls="cartOffcanvasSidebar" class="cart-btn header-btn">
                                <div class="btn-left">
                                    <i class="btn-icon bi bi-bag"></i>
                                    <span class="count totalCountItem">2</span>
                                </div>
                                <div class="btn-right">
                                    <span class="btn-text">Your Cart</span>
                                    <span class="price totalAmount">
                                        $ 540</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="header-bottom">
            <nav class="navbar navbar-expand-lg navbar-dark">
                <div class="container">
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                            <li class="nav-item dropdown pe-2">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    Home
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">Home-1</a></li>
                                    <li><a class="dropdown-item" href="#">Home-2</a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li><a class="dropdown-item" href="#">Something else here</a></li>
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    Shop
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">shop-1</a></li>
                                    <li><a class="dropdown-item" href="#">shop-2</a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li><a class="dropdown-item" href="#">Something else here</a></li>
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    Page
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">page-1</a></li>
                                    <li><a class="dropdown-item" href="#">page-2</a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li><a class="dropdown-item" href="#">Something else here</a></li>
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    Blog
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">blog-1</a></li>
                                    <li><a class="dropdown-item" href="#">blog-2</a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li><a class="dropdown-item" href="#">Something else here</a></li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="#">Contact Us</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="#">About Us</a>
                            </li>
                        </ul>
                        <div class="navbar-text">
                            <span><i class="bi bi-telephone"></i></span>
                            <span>(218) 555 0114</span>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <div class="hero-section container">
        <div class="left-box">
            <div class="text-area">
                <h1>Fresh and Healthy <br> Organic Food</h1>
                <div class="text">
                    <div class="side-bar"></div>
                    <div>
                        <p>Sale Up to <span>30% OFF</span></p>
                        <p>Free Shipping on all your order</p>
                    </div>
                </div>
                <button>Shop Now <i class="fa-solid fa-arrow-right"></i></button>
            </div>
            <div class="left-box-img">
                <img src="{{ asset('images/hero-left-removebg-preview.png') }}" alt="Logo">

            </div>
        </div>
        <div class="right-box">
            <div class="top-box">
                <div class="text-area">
                    <p>SUMMER SALE</p>
                    <h2>75% OFF</h2>
                    <p class="second-p">Only Fruits and Vegetable</p>
                    <a href="" class="right-box-a">Shop Now <i class="fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="right-box-img">
                    <img src="{{ asset('images/hero-right-box.png') }}" alt="Logo">

                </div>
            </div>
            <div class="bottom-box">
                <div class="text-area">
                    <p>BEST DEAL</p>
                    <h2>Special Products <br> Deal of the Month</h2>
                    <a href="" class="right-box-a">Shop Now <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
    <!-- Features -->
    <section class="container my-5">
        <div class="row text-center g-4">
            <div class="col-md-3 col-6">
                <i class="fas fa-truck fa-2x text-success mb-2"></i>
                <p>Free Shipping<br><small>on all your order</small></p>
            </div>
            <div class="col-md-3 col-6">
                <i class="fas fa-headset fa-2x text-success mb-2"></i>
                <p>Customer Support 24/7<br><small>Instant access to support</small></p>
            </div>
            <div class="col-md-3 col-6">
                <i class="fas fa-shield-alt fa-2x text-success mb-2"></i>
                <p>100% Secure Payment<br><small>We ensure your money is safe</small></p>
            </div>
            <div class="col-md-3 col-6">
                <i class="fas fa-medal fa-2x text-success mb-2"></i>
                <p>Money-Back Guarantee<br><small>30 Days Money-Back Guarantee</small></p>
            </div>
        </div>
    </section>

    <!-- Popular Categories -->
    <section class="container my-5">
        <div class="d-flex justify-content-between mb-4">
            <h3 class="fw-bold">Popular Categories</h3>
            <a href="#" class="text-success">View All →</a>
        </div>
        <div class="row g-4">
            <!-- Use similar placeholder images for categories -->
            <div class="col-lg-2 col-4">
                <div class="category-card"><img
                        src="https://c8.alamy.com/comp/J1D2NT/big-set-icons-food-flat-style-fruits-vegetables-meat-fish-bread-milk-J1D2NT.jpg"
                        alt="Fresh Fruit">
                    <p>Fresh Fruit</p>
                </div>
            </div>
            <div class="col-lg-2 col-4">
                <div class="category-card"><img
                        src="https://thumbs.dreamstime.com/b/set-food-icons-arranged-categories-fruit-vegetables-meat-dairy-desserts-breakfast-foods-isolated-colorful-vector-images-138740576.jpg"
                        alt="Fresh Vegetables">
                    <p>Fresh Vegetables</p>
                </div>
            </div>
            <!-- Repeat for other categories with same images or find more -->
            <!-- ... -->
        </div>
    </section>

    <!-- Popular Products -->
    {{-- <section class="container my-5">
        <div class="d-flex justify-content-between mb-4">
            <h3 class="fw-bold">Popular Products</h3>
                    <a href="{{ route('products.index') }}" class="text-success">View All →</a>
                    @foreach($hotProducts as $hotProduct)
                        <div>
                            <h3>{{ $hotProduct->name }}</h3>
                            <p>{{ $hotProduct->Price }}</p>
                            <img src="{{ asset('storage/' . $hotProduct->image) }}" alt="{{ $hotProduct->name }}"
                                >
                        </div>
                    @endforeach


                </div> --}}
         
       
      

    <!-- Ad Banners -->
    <section class="container my-5">
        <h3>Sale of the Month</h3>
        <div class="row g-4">
            <div class="col-md-4">
                
                    
                     <a href="{{ route('products.index') }}" class="text-success">View All →</a>
                    @foreach($items as $item)
                     {{ $item->name }} <br>
                     {{ $item->Price }} <br>
                     {{ $item->type }} <br>
                     
                     
                           <img src="{{ asset('storage/'.$item->image) }}"
     alt="{{ $item->name }}">
                     {{ $item->quantity }} <br>
                    <p> Description: {{ $item->detail->description ?? 'No description' }}</p> 

                    <p>  Weight: {{ $item->detail->weight ?? 'No weight' }} </p><br>

<form action="{{ route('cart.add', ['type' => $item->type, 'id' => $item->id]) }}" method="POST">
@csrf
<button type="submit">Add To Cart</button>
</form>
                  @csrf
                
                <a href="{{ route('cart') }}">View Cart</a>
               </form>
                        </div>
                    @endforeach

                    </div>
                {{-- </div>
            </div>
            <div class="col-md-4">
                <div class="banner-ad bg-dark p-5 text-center">
                    <h3>85% FAT FREE</h3>
                    <h2>Low-Fat Meat</h2>
                    <h4>Started at $79.99</h4>
                    <a href="#" class="btn btn-light">Shop Now →</a>
                    <img src="https://koshermeatstore.com/cdn/shop/products/Serving_suggestion_Minute_Steak_2_400x@2x.jpg?v=1737667067"
                        alt="Meat" class="img-fluid mt-3">
                </div>
            </div>
            <div class="col-md-4">
                <div class="banner-ad bg-warning p-5 text-center text-dark">
                    <h3>SUMMER SALE</h3>
                    <h2>100% Fresh Fruit</h2>
                    <h4>Up to 64% OFF</h4>
                    <a href="#" class="btn btn-dark">Shop Now →</a>
                    <img src="https://images.sbs.com.au/dims4/default/6ab3fea/2147483647/strip/true/crop/700x394+0+45/resize/1280x720!/quality/90/?url=http%3A%2F%2Fsbs-au-brightspot.s3.amazonaws.com%2Fdrupal%2Fyourlanguage%2Fpublic%2F9845bf4d-f531-4e21-b1a0-ca5c47657bfb.jpeg&imwidth=1280"
                        alt="Fruits" class="img-fluid mt-3">
                </div>
            </div>
        </div> --}}
    </section>

    <section></section>
    <a href="{{ route('cart') }}">View Cart</a>

    </section>
    <!-- Leaf Banner -->
    {{-- <h2>Your Cart</h2>

<table >
<tr>
<th>Name</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>
</tr>

@php $grandTotal = 0; @endphp

@foreach($cart as $id => $details)

@php
$total = $details['price'] * $details['quantity'];
$grandTotal += $total;
@endphp

<tr>

<td>{{ $details['name'] }}</td>

<td>{{ $details['price'] }}</td>

<td>{{ $details['quantity'] }}</td>

<td>{{ $total }}</td>

</tr>

@endforeach

<tr>

<td colspan="3">Grand Total</td>

<td>{{ $grandTotal }}</td>

</tr>

</table> --}}



    <div class="container my-5">
        <div class="product-grid">

            <!-- FEATURED CARD (BIG) -->
            <div class="product-card featured">
                <span class="discount">30% OFF</span>
                <img src="apple.jpg">
                <h5 class="mt-2">Featured Product</h5>
                <div class="stars">★★★★★</div>
                <div class="price">$120</div>
                <p class="text-muted small">
                    Bigger blended card covering two rows and three columns.
                </p>
            </div>

            <!-- ROW 1 (2 SMALL CARDS) -->
            <div class="product-card">
                <span class="discount">10%</span>
                <img src="chinese-cabase.jpg">
                <h6 class="mt-2">Product</h6>
            </div>

            <div class="product-card">
                <span class="discount">15%</span>
                <img src="lettuce.jpg">
                <h6 class="mt-2">Product</h6>
            </div>

            <div class="product-card">
                <span class="discount">15%</span>
                <img src="">
                <h6 class="mt-2">Product</h6>
            </div>

            <!-- ROW 2 (2 SMALL CARDS) -->
            <div class="product-card">
                <span class="discount">20%</span>
                <img src="">
                <h6 class="mt-2">Product</h6>
            </div>

            <div class="product-card">
                <span class="discount">5%</span>
                <img src="">
                <h6 class="mt-2">Product</h6>
            </div>

            <div class="product-card">
                <span class="discount">5%</span>
                <img src="">
                <h6 class="mt-2">Product</h6>
            </div>

            <!-- ROW 3 (5 NORMAL CARDS) -->
            <div class="product-card"><img src="">
                <h6>Product</h6>
            </div>
            <div class="product-card"><img src="">
                <h6>Product</h6>
            </div>
            <div class="product-card"><img src="">
                <h6>Product</h6>
            </div>
            <div class="product-card"><img src="">
                <h6>Product</h6>
            </div>
            <div class="product-card"><img src="">
                <h6>Product</h6>
            </div>

        </div>
    </div>


    <!-- Footer -->
    <footer class="py-5">
        <div class="container">
            <!-- Add footer content: testimonials, newsletter, links etc. similar to screenshot -->
            <div class="row">
                <div class="col-md-3">
                    <h5>EcoBazar</h5>
                    <p>Morbi cursus porttitor enim lobortis...</p>
                    <p><i class="fas fa-phone"></i> (219) 555-0114</p>
                    <p><i class="fas fa-envelope"></i> info@example.com</p>
                </div>
                <!-- Other columns: My Account, Help, Proxy, Categories -->
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; 2026 EcoBazar. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
@endsection