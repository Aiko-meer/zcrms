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
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-format-list-bulleted"></i>
                </span> Recipe Table
              </h3>
              <nav aria-label="breadcrumb">
                <ul class="breadcrumb">
                  <li class="breadcrumb-item active" aria-current="page">
                    <span></span>Overview <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                  </li>
                </ul>
              </nav>
            </div>
            
            
            
            <div class="row">
              <div class="col-12 grid-margin">
                <div class="card">
                  <div class="card-body">
                   <div class="user-section d-flex justify-content-between align-items-center mb-3">
                        <h4 class="card-title mb-0">RECIPE List</h4>

                        <button type="button" class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addRecipeModal">
                            <i class="mdi mdi-food"></i> Add Recipe
                        </button>
                    </div>
                    <!-- Search box below -->
                    <div class="mb-3">
                        <input type="text" id="userSearch" class="form-control" placeholder="Search users..." onkeyup="filterUsers()">
                    </div>
                    <div class="table-responsive">
                    <table class="table">
    <thead>
        <tr>
            <th>Name</th>
            <th>Tribe</th>
            <th>Dish Type</th>
            <th>Status</th>
            <th>Date Posted</th>
            <th style="text-align:center;">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($recipes as $recipe)
        <tr>
            <td>{{ $recipe->name }}</td>
            <td>{{ $recipe->tribe }}</td>
            <td>{{ $recipe->type }}</td>
            <td>
                @if ($recipe->status == 'Active')
                    <label class="badge badge-gradient-success">Active</label>
                @else
                    <label class="badge badge-gradient-danger">Inactive</label>
                @endif
            </td>
            <td>{{ $recipe->created_at->format('M d, Y') }}</td>

            <td style="text-align:center;">
                <a href="{{ route('recipe.show', $recipe->id) }}" class="btn btn-sm btn-primary me-1">
                    View
                </a>
              <form action="{{ route('recipe.destroy', $recipe->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $recipe->id }})">
        Delete
    </button>
    <form id="delete-form-{{ $recipe->id }}" 
      action="{{ route('recipe.destroy', $recipe->id) }}" 
      method="POST" 
      style="display: none;">
    @csrf
    @method('DELETE')
</form>


            </td>
        </tr>
        @endforeach
    </tbody>
</table>

                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
    
<!-- Add Recipe Modal -->
<div class="modal fade" id="addRecipeModal" tabindex="-1" aria-labelledby="addRecipeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addRecipeModalLabel">Add New Recipe</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form id="addRecipeForm" action="{{ route('recipe.store') }}" method="POST" enctype="multipart/form-data" class="p-3">
        @csrf
        <!-- Recipe Name -->
        <div class="form-group mb-3">
          <label for="recipeName">Recipe Name</label>
          <input type="text" name="name" class="form-control" id="recipeName" required>
        </div>

        <!-- Description -->
        <div class="form-group mb-3">
          <label for="recipeDescription">Description</label>
          <textarea name="description" class="form-control" id="recipeDescription" rows="3" required></textarea>
        </div>

        <!-- Ingredients -->
        <div class="form-group mb-3">
          <label>Ingredients</label>
          <div id="ingredientsList">
            <div class="input-group mb-2">
                <input type="text" name="ingredients[]" class="form-control" placeholder="Ingredient">
                <button type="button" class="btn btn-danger" onclick="removeIngredient(this)">Remove</button>
            </div>
        </div>
        <button type="button" class="btn btn-primary mt-2" onclick="addIngredient()">Add Ingredient</button>
        </div>

        <!-- Cooking Time -->
        <div class="form-group mb-3">
          <label for="cookingTime">Cooking Time</label>
          <input type="text" name="cooking_time" class="form-control" id="cookingTime" required>
        </div>

        <!-- Difficulty -->
        <div class="form-group mb-3">
          <label for="difficulty">Difficulty</label>
          <select name="difficulty" class="form-select" id="difficulty">
            <option>Easy</option>
            <option selected>Medium</option>
            <option>Hard</option>
          </select>
        </div>

        <div class="form-group mb-3">
          <label for="difficulty">Dish Type</label>
          <select name="type" class="form-select" id="difficulty">
            <option>Soup</option>
            <option selected>Dessert</option>
            <option>Fish</option>
            <option >Meat</option>
          </select>
        </div>

        <div class="form-group mb-3">
          <label for="difficulty">Tribe Dish</label>
          <select name="tribe" class="form-select" id="difficulty">
             @foreach ($tribes as $tribe)
            <option>{{ $tribe->name }}</option>
            @endforeach
          </select>
        </div>

        <!-- Dish Image -->
        <div class="form-group mb-3">
          <label for="dishImage">Dish Image</label>
          <input type="file" name="image" id="dishImage" class="form-control" accept="image/*" onchange="previewDishImage(event)">
          <div class="mt-2 text-center">
            <img id="dishImagePreview" src="https://via.placeholder.com/250" alt="Dish Image" class="img-fluid rounded" style="max-height: 250px;">
          </div>
        </div>

        <!-- Instructions -->
        <div class="form-group mb-3">
          <label for="instructions">Instructions</label>
         <textarea name="instructions" class="form-control" id="instructions" rows="5"></textarea>
        </div>

        <!-- Action Buttons -->
        <div class="modal-footer">
          <button type="submit" class="btn btn-gradient-primary">Save Recipe</button>
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function confirmDelete(id) {
    Swal.fire({
        title: "Are you sure?",
        text: "This recipe will be permanently deleted!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it"
    }).then((result) => {
        if (result.isConfirmed) {
            // Submit hidden delete form
            document.getElementById('delete-form-' + id).submit();
        }
    });
}
</script>

@include('admin.header.footer')