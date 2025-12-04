@include('admin.header.header')
  <body>
    <div class="container-scroller">
      
      <!-- partial:partials/_navbar.html -->
      @include('admin.layout.nav')
      <!-- partial -->
      <div class="container-fluid page-body-wrapper">
        <!-- partial:partials/_sidebar.html -->
        @include('admin.layout.side')
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title"> Form elements </h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="#">Forms</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Form elements</li>
                </ol>
              </nav>
            </div>
            <div class="row">
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Recipe Details</h4>
                    <p class="card-description"> {{$recipe->name}} </p>
                        <div class="mb-4 text-center">
                        <img id="dishImagePreview" src="{{ asset('uploads/recipes/'.$recipe->image) }}" 
                            alt="Spaghetti" class="img-fluid rounded" style="max-height: 250px;">
                        </div>
                    <form class="forms-sample" method="POST" action="{{ route('recipe.update', $recipe->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <!-- Recipe Name -->
    <div class="form-group">
        <label for="recipeName">Recipe Name</label>
        <input type="text" class="form-control" id="recipeName" name="name" value="{{ $recipe->name }}">
    </div>

    <!-- Description -->
    <div class="form-group">
        <label for="description">Description</label>
        <textarea class="form-control" id="description" name="description" rows="6">{{ $recipe->description }}</textarea>
    </div>

    <!-- Ingredients -->
    <div class="form-group">
        <label>Ingredients</label>
        <div id="ingredientsList">
            @foreach($recipe->ingredients as $ingredient)
            <div class="input-group mb-2">
                <input type="text" name="ingredients[]" class="form-control" value="{{ $ingredient->name }}">
                <button type="button" class="btn btn-danger" onclick="removeIngredient(this)">Remove</button>
            </div>
            @endforeach
        </div>
        <button type="button" class="btn btn-primary mt-2" onclick="addIngredient()">Add Ingredient</button>
    </div>

    <!-- Cooking Time -->
    <div class="form-group">
        <label for="cookingTime">Cooking Time</label>
        <input type="text" class="form-control" id="cookingTime" name="cooking_time" value="{{ $recipe->cooking_time }}">
    </div>

    <!-- Difficulty -->
    <div class="form-group">
        <label for="difficulty">Difficulty</label>
        <select class="form-select" id="difficulty" name="difficulty">
            <option {{ $recipe->difficulty == 'Easy' ? 'selected' : '' }}>Easy</option>
            <option {{ $recipe->difficulty == 'Medium' ? 'selected' : '' }}>Medium</option>
            <option {{ $recipe->difficulty == 'Hard' ? 'selected' : '' }}>Hard</option>
        </select>
    </div>

    <!-- Dish Image -->
    <div class="form-group">
        <label for="dishImage">Dish Image</label>
        <input type="file" id="dishImage" name="image" class="form-control" accept="image/*" onchange="previewDishImage(event)">
    </div>

    <!-- Action Buttons -->
    <button type="submit" class="btn btn-gradient-primary me-2">Save Recipe</button>
    <a href="{{route ('recipe.index')}}" class="btn btn-light">Back</a>
</form>

                  </div>
                </div>
              </div>

            </div>
            <div class="row">
              <div class="col-12 grid-margin">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Comments</h4>
                    <div class="table-responsive">
                      <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($comments as $comment)
                            <tr>
                                <td>{{ $comment->name }}</td>
                                <td>{{ $comment->created_at->format('M d, Y') }}</td>
                                <td>
                                    <!-- View Message Button -->
                                    <button class="btn btn-sm btn-primary view-message-btn"
                                        data-name="{{ $comment->name }}"
                                        data-email="{{ $comment->email }}"
                                        data-subject="{{ $comment->subject }}"
                                        data-message="{{ $comment->message }}">
                                        View
                                    </button>

                                    <!-- Delete Button -->
                                    <form action="{{ route('comments.delete', $comment->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                       <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this comment?')">
                                        Delete
                                    </button>

                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">No comments available</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
<!--modal-->
<div class="modal fade" id="messageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Comment Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p><strong>Name:</strong> <span id="modalName"></span></p>
                <p><strong>Email:</strong> <span id="modalEmail"></span></p>
                <p><strong>Subject:</strong> <span id="modalSubject"></span></p>
                <p><strong>Message:</strong></p>
                <p id="modalMessage" class="border p-3 rounded"></p>
            </div>

        </div>
    </div>
</div>
<script>
document.querySelectorAll('.view-message-btn').forEach(button => {
    button.addEventListener('click', function() {
        // Fill modal
        document.getElementById('modalName').textContent = this.dataset.name;
        document.getElementById('modalEmail').textContent = this.dataset.email;
        document.getElementById('modalSubject').textContent = this.dataset.subject;
        document.getElementById('modalMessage').textContent = this.dataset.message;

        // Show modal
        let modal = new bootstrap.Modal(document.getElementById('messageModal'));
        modal.show();
    });
});
</script>

          

   
@include('admin.header.footer')