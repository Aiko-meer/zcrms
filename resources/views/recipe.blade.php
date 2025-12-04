@include('header.header')

    <!-- ##### Breadcumb Area Start ##### -->
    <div class="breadcumb-area bg-img bg-overlay" style="background-image: url({{ asset('uploads/recipes/'.$recipes->image) }});">
        <div class="container h-100">
            <div class="row h-100 align-items-center">
                <div class="col-12">
                    <div class="breadcumb-text text-center">
                        <h2>Recipe</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ##### Breadcumb Area End ##### -->

    <div class="receipe-post-area section-padding-80">

        <!-- Receipe Post Search -->
       

        <!-- Receipe Slider -->
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="receipe-slider owl-carousel">
                        <img src="img/bg-img/bg5.jpg" alt="">
                        <img src="img/bg-img/bg5.jpg" alt="">
                        <img src="img/bg-img/bg5.jpg" alt="">
                    </div>
                </div>
            </div>
        </div>

        <!-- Receipe Content Area -->
        <div class="receipe-content-area">
            <div class="container">

                <div class="row">
                    <div class="col-12 col-md-8">
                        <div class="receipe-headline my-5">
                            <span>{{ $recipes->created_at->format('M d, Y') }}</span>
                            <h2>{{$recipes->name}}</h2>
                            <div class="receipe-duration">
                                <h6>Cook: {{$recipes->cooking_time}}</h6>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-lg-8">
                        <!-- Single Preparation Step -->
                      @foreach ($sentences as $sentence)
                            <div class="single-preparation-step d-flex">
                                <h4>{{ $loop->iteration }}</h4> <!-- 1.0, 2.0, 3.0, ... -->
                                <p>{{ $sentence }}</p>
                            </div>
                        @endforeach
                    </div>

                    <!-- Ingredients -->
                    <div class="col-12 col-lg-2">
                        <div class="ingredients">
                            <h4>Ingredients</h4>
                            @foreach($recipes->ingredients as $ingredient)
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck{{$loop->index}}">
                                    <label class="custom-control-label" for="customCheck{{$loop->index}}">
                                        {{$ingredient->name}}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="row mt-5">
    <div class="col-12">
        <div class="section-heading text-left">
            <h3>Comments</h3>
        </div>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Comment</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recipes->comments as $comment)
                    <tr>
                        <td>{{ $comment->name }}</td>
                        <td>
                            <strong>{{ $comment->subject }}</strong><br>
                            {{ $comment->message }}
                        </td>
                        <td>{{ $comment->created_at->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            No comments yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


                <div class="row">
                    <div class="col-12">
                        <div class="section-heading text-left">
                            <h3>Leave a comment</h3>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="contact-form-area">
                            <form action="{{route('recipe.comment')}}" method="post">
                                @csrf
                                <div class="row">
                                    <div class="col-12 col-lg-6">
                                        <input type="text" class="form-control" id="name" name="name" placeholder="Name">
                                        <input type="text" value="{{$recipes->id}}" name="recipe_id" hidden>
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        <input type="email" class="form-control" id="email" name="email" placeholder="E-mail">
                                    </div>
                                    <div class="col-12">
                                        <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject">
                                    </div>
                                    <div class="col-12">
                                        <textarea name="message" class="form-control" id="message"  cols="30" rows="10" placeholder="Message"></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button class="btn delicious-btn mt-30" type="submit">Post Comments</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

   @if(session('error'))
<script>
    alert("{{ session('error') }}");
</script>
@endif



    <!-- ##### Footer Area Start ##### -->
  @include('header.footer')