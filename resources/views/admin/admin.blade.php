@include('admin.header.header')
  <body>
    <div class="container-scroller">
      
      <!-- partial:partials/_navbar.html -->
      @include('admin.layout.nav')
      <!-- partial -->
      <div class="container-fluid page-body-wrapper">
        <!-- partial:partials/_sidebar.html -->
        @include('admin.layout.side')
        <!-- partial -->
        @include('admin.layout.content')
          <!-- content-wrapper ends -->
          <!-- partial:partials/_footer.html -->
@include('admin.header.footer')