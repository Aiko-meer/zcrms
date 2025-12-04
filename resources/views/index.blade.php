 
 @include('header.header')    

 <!-- ##### Hero Area Start ##### -->
   @include('section.section1')
    <!-- ##### Hero Area End ##### -->


    

    <!-- ##### Follow Us Instagram Area Start ##### -->
    @include('section.follow')
    <!-- ##### Follow Us Instagram Area End ##### -->
     @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
 @include('header.footer')  
  