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
                  <i class="mdi mdi-folder-open"></i>
                </span> Tribe Category Table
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
                        <h4 class="card-title mb-0">TRIBE Category</h4>

                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addUserModal">
                            <i class="mdi mdi-account-plus"></i> Add Tribe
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
                            <th>Language</th>
                            <th>Status</th>
                            <th>Last Update</th>
                            <th style="text-align:center;">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                          @forelse($tribes as $tribe)

                   <tr data-id="{{ $tribe->id }}">
                    <td>{{ $tribe->name }}</td>
                    <td>{{ $tribe->language }}</td>
                    <td>{{ $tribe->status }}</td>
                    <td>{{ $tribe->created_at->format('M d, Y') }}</td>
                    <td style="text-align:center;">
                            <!-- Action buttons -->
                            <button class="btn btn-sm btn-primary me-1" onclick="editRow(this)">Edit</button>
                            <button class="btn btn-sm btn-danger" onclick="deleteRow(this)">
                                Delete
                            </button>
                            </td>
                    @empty
                            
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

          <!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addUserModalLabel">Add New Tribe</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="addUserForm" action="{{route('tribe.store')}}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label for="userName" class="form-label">Tribe Name</label>
            <input type="text" class="form-control" name="name" id="userName" required>
          </div>
          <div class="mb-3">
            <label for="userUsername" class="form-label">Language</label>
            <input type="text" class="form-control" name="language" id="userUsername" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Tribe Modal -->
<div class="modal fade" id="editTribeModal" tabindex="-1" aria-labelledby="editTribeModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="editTribeForm" method="POST" action="">
        @csrf
        @method('PUT')
        <div class="modal-header">
          <h5 class="modal-title" id="editTribeModalLabel">Edit Tribe</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="editTribeId">

          <div class="mb-3">
            <label for="editTribeName" class="form-label">Tribe Name</label>
            <input type="text" class="form-control" name="name" id="editTribeName" required>
          </div>

          <div class="mb-3">
            <label for="editTribeLanguage" class="form-label">Language</label>
            <input type="text" class="form-control" name="language" id="editTribeLanguage" required>
          </div>

          <div class="mb-3">
            <label for="editTribeStatus" class="form-label">Status</label>
            <select class="form-select" name="status" id="editTribeStatus">
              <option value="Active">Active</option>
              <option value="Inactive">Inactive</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save Changes</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script>
function editRow(button) {
    // Get the row
    const row = button.closest('tr');

    // Get data from row
    const name = row.cells[0].innerText;
    const language = row.cells[1].innerText;
    const status = row.cells[2].innerText;
    
    // Get the tribe ID (add data-id to the row)
    const id = row.dataset.id;

    // Populate modal inputs
    document.getElementById('editTribeId').value = id;
    document.getElementById('editTribeName').value = name;
    document.getElementById('editTribeLanguage').value = language;
    document.getElementById('editTribeStatus').value = status;

    // Set form action URL
    const form = document.getElementById('editTribeForm').action = "/tribe/" + id; // assumes RESTful route: tribes.update

    // Show modal
    var editModal = new bootstrap.Modal(document.getElementById('editTribeModal'));
    editModal.show();
}
</script>


@include('admin.header.footer')