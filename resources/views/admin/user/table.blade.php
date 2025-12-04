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
                  <i class="mdi mdi-account-outline"></i> <!-- Outlined style -->
                </span> User Table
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
                        <h4 class="card-title mb-0">USERS</h4>

                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addUserModal">
                            <i class="mdi mdi-account-plus"></i> Add User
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
                            <th>Username</th>
                            <th>Status</th>
                            <th>Account Created</th>
                            <th style="text-align:center;">Action</th>
                        </tr>
                        </thead>
                         <tbody>
@foreach($users as $user)
    <tr>
        <td>{{ $user->name }}</td>
        <td>{{ $user->username }}</td>
        <td>
            @if($user->status == 'Active')
                <label class="badge badge-gradient-success">Active</label>
            @else
                <label class="badge badge-gradient-danger">Inactive</label>
            @endif
        </td>
        <td>{{ $user->created_at->format('M d, Y') }}</td>

        <td style="text-align:center;">
     <button class="btn btn-sm btn-primary" onclick='editUser(@json($user))'>
              Edit
          </button>
          <form action="{{ route('users.destroy', $user->id) }}" class="d-inline" method="POST" id="deleteForm{{ $user->id }}">
    @csrf
    @method('DELETE')
    <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $user->id }})">Delete</button>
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

              <!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addUserModalLabel">Add New User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
     <form id="addUserForm" method="POST" action="{{ route ('users.store')}}">
    @csrf
    <div class="modal-body">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" name="name" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" name="username" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select class="form-select" name="status" required>
                <option value="Active" selected>Active</option>
                <option value="Inactive">Inactive</option>
            </select>
        </div>
    </div>

    <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Save User</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
    </div>
</form>
    </div>
  </div>
</div>
@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif


<!-- edit-->
 <!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editUserModalLabel">Edit User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form id="editUserForm" method="POST" action="">
        @csrf
        @method('PUT') <!-- important for updating -->

        <div class="modal-body">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" class="form-control" name="name" id="editUserName" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" class="form-control" name="username" id="editUsername" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" id="editEmail" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password" id="editPassword">
                <small class="text-muted">Leave blank to keep current password</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select class="form-select" name="status" id="editStatus" required>
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>
        </div>

        <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Update User</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>

    </div>
  </div>
</div>
<script>
  function editUser(user) {
    // Set the form action to the update route
    document.getElementById('editUserForm').action = `/users/${user.id}`;

    // Fill the form fields
    document.getElementById('editUserName').value = user.name;
    document.getElementById('editUsername').value = user.username;
    document.getElementById('editEmail').value = user.email;
    document.getElementById('editPassword').value = ''; // leave blank
    document.getElementById('editStatus').value = user.status;

    // Show the modal
    const editModal = new bootstrap.Modal(document.getElementById('editUserModal'));
    editModal.show();
}

</script>
<script>
window.confirmDelete = function(id) {
    Swal.fire({
        title: "Are you sure?",
        text: "This user will be permanently deleted.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.getElementById('deleteForm' + id);
            if(form) {
                form.submit();
            } else {
                console.error('Form not found: deleteForm' + id);
            }
        }
    });
}

</script>


@include('admin.header.footer')