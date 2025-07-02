
    <!-- Footer Start -->
    <div
      class="pt-5 mt-5 container-fluid bg-dark footer wow fadeIn"
      data-wow-delay="0.1s"
    >
      <div class="container py-5">
        <div class="row g-5">
          <div class="col-lg-3 col-md-6">
            <h1 class="mb-4 text-white">
              <img
                class="img-fluid me-3"
                src="{{ asset('assets/images/logos/logorsm.png') }}"
                alt=""
              />
            </h1>
            <p>
              Nuestro modelo de Control de Tercerizaciones va más allá de la reducción de costos.
              Nuestro equipo especializado le permitirá externalizar con éxito procesos y
              actividades que serán gestionados de manera ordenada y planificada.
            </p>
            <div class="pt-2 d-flex">
              <a class="btn btn-square me-1" href="https://twitter.com/RSMUruguay"
              target="_blank"><i class="fab fa-twitter"></i
              ></a>
              <a class="btn btn-square me-1" href="https://instagram.com/rsmuy/"
              target="_blank"><i class="fab fa-instagram"></i
              ></a>
              <a class="btn btn-square me-1" href="https://facebook.com/RSM-Uruguay-1436789883236262/timeline/"
              target="_blank"><i class="fab fa-facebook-f"></i
              ></a>
              <a class="btn btn-square me-0" href="https://linkedin.com/company/rsm-unity"
              target="_blank"><i class="fab fa-linkedin-in"></i
              ></a>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <h5 class="mb-4 text-light">{{ __('Address') }}</h5>
            <p>
              <i class="fa fa-map-marker-alt me-3"></i>Gral. Dr. Arturo J. Baliñas
                 (ex Plaza Cagancha) 1145, Piso 6
              (11100), Montevideo, Uruguay
            </p>
            <p class="d-flex align-items-center"><i class="fa fa-phone-alt me-2"></i>+598 2903 0313</p>
            <p class="d-flex align-items-center"><i class="fa fa-envelope me-2"></i>agustina.silva@rsmuruguay.com</p>
            <p class="d-flex align-items-center"><i class="fa fa-envelope me-2"></i>gabriel.techera@rsmuruguay.com</p>
            <p class="d-flex align-items-center"><i class="fa fa-envelope me-2"></i>tercerizacion@rsmuruguay.com</p>
          </div>
          <div class="col-lg-3 col-md-6">
            <h5 class="mb-4 text-light">{{ __('Quick Links') }}</h5>
            <a class="btn btn-link" href="https://www.rsm.global/uruguay/es/rsm-uruguay"  target="_blank">{{ __('About Us') }}</a>
            <a class="btn btn-link" href="https://www.rsm.global/uruguay/es/cont%C3%A1ctenos"  target="_blank">{{ __('Contact Us') }}</a>
            <a class="btn btn-link" href="https://www.rsm.global/uruguay/es" target="_blank">{{ __('Our Services') }}</a>
            <a class="btn btn-link" href="https://www.rsm.global/uruguay/es/terms-and-conditions" target="_blank">{{ __('Terms & Condition') }}</a>

          </div>

        </div>
      </div>
      <div class="container-fluid copyright">
        <div class="container">
          <div class="row">
            <div class="mb-3 text-center col-md-6 text-md-start mb-md-0">
              &copy; <a href="https://www.rsm.global/uruguay/es" target="_blank">RSM - UY</a> <?php echo "" . date ("Y"); ?>, {{ __('All Right Reserved') }}.
            </div>

          </div>
        </div>
      </div>
    </div>
    <!-- Footer End -->

    <!-- Back to Top -->


    <!-- JavaScript Libraries -->
    <script src="{{ asset('assets/js/jquery-3.6.1.min.js') }}"></script>
    <script src="{{ asset('assets/scss/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('assets/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('assets/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('assets/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets/lib/counterup/counterup.min.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('assets/js/main.js') }}"></script>
