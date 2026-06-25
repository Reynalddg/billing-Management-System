@section('body-style', 'margin:0; padding:0; min-height:100vh; background:#fff;')
 
@include('partials.header')
@include('partials.modal')

<style>

.hero-btn {
    border-radius: 35px;
    padding: 14px 38px;
    font-weight: 600;
}
.hero-btn-primary {
    background: black;
    color: #003366;
}
.hero-btn-primary:hover {
    background: black;
}
.hero-btn-outline {
    border: 2px solid black;
    color: black;
}
.hero-btn-outline:hover {
    background: black;
    color: #003366;
}




</style>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top" >
  <div class="container-fluid">

    <a class="navbar-brand d-flex align-items-center" href="/">
      <img src="{{ asset('images/logo.png') }}" class="me-2 logo">

      <div class="d-flex flex-column lh-sm">
          <span class="fw-bold" style="font-size:18px; letter-spacing:0.5px; margin-bottom:3px">MCCC </span>
          <span class="fw-bold" style="font-size:18px; letter-spacing:0.5px;">IT SOLUTIONS</span>
      </div>
    </a>

    <!-- MOBILE TOGGLER -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- NAVIGATION LINKS -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto fw-semibold me-5 ">
        <li class="nav-item">
           <a class="nav-link" href="#about">About</a>
        </li>
        <li>
            <a href="#contacts" class="nav-link">Contacts</a>
        </li>
         <li class="nav-item">
          <a class="nav-link login-btn" href="{{ route('login') }}">Login</a>
        </li>
      </ul>
    </div>

  </div>
</nav>


    <!-- Hero section-->
<div class="hero">
     <div class="overlay"></div>
    <div class="container d-flex flex-column flex-lg-row align-items-center justify-content-between text-center text-lg-start">

        <div class="hero-content  flex-lg-grow-1">
            <h1 class="hero-title fw-bold text-white text-center text-lg-start">
          MCCC IT SOLUTIONS
              </h1>
              <p class="hero-subtitle text-black ">
                  YOUR BEST BROADBAND DEALS
              </p>

            <p class="mb-4 fw-bold">
                <span class="rotate-words">
                      <span>FAST INTERNET</span>
                      <span>AFFORDABLE PLANS</span>
                      <span>QUALITY IS OUR TOP PRIORITY</span>
                </span>
            </p>

            <span id="services"></span>
                <div>
                 <a href="{{ route('login') }}" class="btn hero-btn text-white hero-btn-primary">Login</a>
            </div>
        </div>

 

    </div>
</div>



<section id="about" style="background:#f7f9fc; min-height:80vh;">
  <div class="container-fluid p-0">

    <div class="row g-0 align-items-stretch">

      <!-- LEFT SIDE (FULL IMAGE) -->
      <div class="col-md-6 position-relative">
        <img src="{{ asset('images/about.jpg') }}" 
             style="width:100%; height:80vh; object-fit:cover;">

        <!-- OPTIONAL DARK OVERLAY -->
        <div style="
            position:absolute;
            top:0; left:0;
            width:100%; height:100%;
            background: rgba(0,0,0,0.3);
        "></div>
      </div>

      <!-- RIGHT SIDE -->
      <div class="col-md-6 d-flex align-items-center p-5">

        <div>

          <h2 class="fw-bold mb-3" style="color:#003366;">
            Company and Its Background
          </h2>

          <p style="color:#333; text-align:justify;">
            MCCC IT Solutions is a fiber optic internet service provider offering reliable connectivity 
            within Talavera, Nueva Ecija. Established on January 27, 2020, the company is owned by 
            Mr. Michael V. Antonio. The company is committed to delivering cost-effective and 
            technologically advanced internet solutions for both personal and commercial use.
          </p>

          <hr style="width:80px; border:2px solid #c9a227;">

          <h5 class="fw-bold mt-4" style="color:#003366;">Mission & Vision</h5>

          <p style="color:#444; text-align:justify;">
            MCCC IT Solutions aims to provide fast, reliable, and high-quality internet services to its 
            customers. With a team of customer-oriented professionals, the company ensures excellent 
            service and complete client satisfaction.
          </p>

          <p style="color:#444; text-align:justify;">
            The company envisions expanding its fiber optic services across Talavera, including remote 
            areas, while creating more job opportunities and supporting community growth.
          </p>

        </div>

      </div>

    </div>

  </div>
</section>

<footer class="bg-dark text-white py-5" id="contacts">
  <div class="container">

    <div class="row gy-4">

      <!-- CONTACTS -->
      <div class="col-md-6">
        <h5 class="fw-bold mb-3">Contact Us</h5>

      <div class="row g-0">

  <div class="col-6 mb-1">
    <i class="fas fa-phone-alt me-1 text-light"></i> 0917 188 1414
  </div>

  <div class="col-6 mb-1">
    <i class="fas fa-phone-alt me-1 text-light"></i> 0975 068 8880
  </div>

  <div class="col-6 mb-1">
    <i class="fas fa-phone-alt me-1 text-light"></i> 0917 156 11414
  </div>

  <div class="col-6 mb-1">
    <i class="fas fa-phone-alt me-1 text-light"></i> 0917 540 1414
  </div>

</div>

      

      </div>

      <!-- SOCIAL -->
      <div class="col-md-6 text-md-end">
        <h5 class="fw-bold mb-3">Follow Us</h5>

        <p class="mb-2">
          <i class="fab fa-facebook me-2 text-light"></i>
          MCCC IT SOLUTIONS
        </p>

        <p class="mb-0">
          <i class="fas fa-envelope me-2 text-light"></i>
          mcccitsolutions@gmail.com
        </p>

      </div>

    </div>

    <hr class="border-light my-4">

    <div class="text-center small text-secondary">
      © {{ date('Y') }} MCCC IT Solutions. All rights reserved.
    </div>

  </div>
</footer>


<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
@if(session('error') || $errors->any())
<script>
document.addEventListener('DOMContentLoaded', function () {
    var errorModalEl = document.getElementById('errorModal');
    var errorModal = new bootstrap.Modal(errorModalEl);

    // Set the error content
    @if(session('error'))
        document.getElementById('errorContent').innerText = "{{ session('error') }}";
    @elseif($errors->any())
        document.getElementById('errorContent').innerHTML = "{!! implode('<br>', $errors->all()) !!}";
    @endif

    // Show the error modal
    errorModal.show();

    // When error modal closes, show the login modal
    errorModalEl.addEventListener('hidden.bs.modal', function () {
        var loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
        loginModal.show();
    });
});
</script>
@endif




