
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"class="light-style customizer-hide"
    dir="ltr"
    data-theme="theme-default"
    data-assets-path="<assets>dash/assets/"
    data-template="vertical-menu-template-free">

  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />
    <meta name="keywords"
        content="RSM SGT, admin dashboard, Sistema de Gestión de Tercerización">
    <meta name="description"
        content="RSM SGT, admin dashboard, Sistema de Gestión de Tercerización">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield("titulo","Login") | RSM SGT</title>  

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/favicon.png') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="{{ asset('assets/dash/assets/vendor/fonts/boxicons.css') }}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('assets/dash/assets/vendor/css/core.css') }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('assets/dash/assets/vendor/css/theme-default.css" class="template-customizer-theme-css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/dash/assets/css/demo.css') }}" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('assets/dash/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

    <!-- Page CSS -->
    <!-- Page -->
    <link rel="stylesheet" href="{{ asset('assets/dash/assets/vendor/css/pages/page-auth.css') }}" />
    <!-- Helpers -->
    <script src="{{ asset('assets/dash/assets/vendor/js/helpers.js') }}"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="{{ asset('assets/dash/assets/js/config.js') }}"></script>
  </head>

  <body>
    <!-- Content -->
    <x-guest-layout>
      <x-jet-authentication-card>
          <x-slot name="logo">
              <x-jet-authentication-card-logo />
          </x-slot>
  
          <x-jet-validation-errors class="mb-4" />
  
          @if (session('status'))
              <div class="mb-4 text-sm font-medium text-green-600">
                  {{ session('status') }}
              </div>
          @endif
  
          <form method="POST" action="{{ route('login') }}">
              @csrf
  
              <div>
                  <x-jet-label for="email" value="{{ __('Email') }}" />
                  <x-jet-input id="email" class="block w-full mt-1" type="email" name="email" :value="old('email')" required autofocus />
              </div>
  
              <div class="mt-4">
                  <x-jet-label for="password" value="{{ __('Password') }}" />
                  <x-jet-input id="password" class="block w-full mt-1" type="password" name="password" required autocomplete="current-password" />
              </div>
              @if (Route::has('password.request'))
                      <a href="{{ route('password.request') }}">
                        <small>{{ __('Forgot your password?') }} </small>
                      </a>
              @endif
              
              <div class="block mt-4">
                  <label for="remember_me" class="flex items-center">
                      <x-jet-checkbox id="remember_me" name="remember" />
                      <span class="ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                  </label>
              </div>
  
              <div class="flex items-center justify-end mt-4">
                  
                  <x-jet-button class="ml-2">
                      <a href="/" >CANCELAR</a> 
                  </x-jet-button>
                  <x-jet-button class="ml-4">
                      {{ __('Log in') }}
                  </x-jet-button>
                  
              </div>
          </form>
      </x-jet-authentication-card>
    </x-guest-layout>

      
    <!-- / Content -->

    
    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="{{ asset('assets/dash/assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/dash/assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/dash/assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/dash/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>

    <script src="{{ asset('assets/dash/assets/vendor/js/menu.js') }}"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->

    <!-- Main JS -->
    <script src="{{ asset('assets/dash/assets/js/main.js') }}"></script>

    <!-- Page JS -->

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
  </body>
</html>
