@extends('theme.app')

@section('contenido')


 <!-- Topbar Start -->
 <div class="px-0 py-2 container-fluid bg-dark text-white-50 d-none d-lg-block">
   <div class="row gx-0 align-items-center">
     <div class="px-5 col-lg-7 text-start">
       <div class="h-100 d-inline-flex align-items-center me-4">
         <small class="fa fa-phone-alt me-2"></small>
         <small>+598 2903 0313</small>
       </div>
       <div class="h-100 d-inline-flex align-items-center me-4">
         <small class="far fa-envelope-open me-2"></small>
         <small>tercerizacion@rsmuruguay.com</small>
       </div>
       <div class="h-100 d-inline-flex align-items-center me-4">
         <small class="far fa-clock me-2"></small>
         <small>Lunes - Viernes: 08 AM - 04 PM</small>
       </div>
     </div>
     <div class="px-5 col-lg-5 text-end">
       <div class="h-100 d-inline-flex align-items-center">
         <a class="text-white-50 ms-4" href="https://facebook.com/RSM-Uruguay-1436789883236262/timeline/"
         target="_blank" ><i class="fab fa-facebook-f"></i
         ></a>
         <a class="text-white-50 ms-4" href="https://twitter.com/RSMUruguay"
         target="_blank"><i class="fab fa-twitter"></i
         ></a>
         <a class="text-white-50 ms-4" href="https://linkedin.com/company/rsm-unity"
         target="_blank"><i class="fab fa-linkedin-in"></i
         ></a>
         <a class="text-white-50 ms-4" href="https://instagram.com/rsmuy/"
         target="_blank" ><i class="fab fa-instagram"></i
         ></a>
       </div>
     </div>
   </div>
 </div>
 <!-- Topbar End -->

 <!-- Navbar Start -->
 <nav class="px-4 bg-white navbar navbar-expand-lg navbar-light sticky-top px-lg-5">
   <a href="/" class="navbar-brand d-flex align-items-center">
     <h1 class="m-0">
       <img
         class="img-fluid me-3"
         src="{{ asset('assets/images/logos/logorsm.png') }}"
         alt="LOGO"
       />
     </h1>
   </a>
   <button
     type="button"
     class="navbar-toggler"
     data-bs-toggle="collapse"
     data-bs-target="#navbarCollapse"
   >
     <span class="navbar-toggler-icon"></span>
   </button>
   <div class="collapse navbar-collapse" id="navbarCollapse">
     <div class="py-3 mx-auto rounded navbar-nav bg-light pe-4 py-lg-0">
     </div>
     <a href="{{ route('login') }}" class="px-3 btn btn-primary d-lg-block">{{ __('Log in') }}</a>
   </div>

 </nav>
 <!-- Navbar End -->

 <!-- Carousel Start -->
 <div class="p-0 mb-5 container-fluid wow fadeIn" data-wow-delay="0.1s">
   <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
     <div class="carousel-inner">
       <div class="carousel-item active">
         <img class="w-100" src="{{ asset('assets/images/portada/portada_1.jpg') }}" alt="Image" />
         <div class="carousel-caption">
           <div class="container">
             <div class="row">
              <div class="col-12 col-lg-6">
                <h1 class="mb-4 display-3 text-dark animated slideInDown">
                  Sistema de Control de Tercerizaciones
                </h1>
                <p class="mb-5 fs-5 text-body">
                  <h6 class="text-white text-wrap text-bold"> Alternativa perfecta para mejorar las áreas de oportunidad y reducir costos, a la vez que aumentas la productividad de tus procesos</h6>
                </p>

              </div>
             </div>
           </div>
         </div>
       </div>

     </div>

   </div>
 </div>
 <!-- Carousel End -->



@endsection
