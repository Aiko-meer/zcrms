<div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-home"></i>
                </span> Dashboard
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
              <div class="col-md-4 stretch-card grid-margin">
                <div class="card bg-gradient-danger card-img-holder text-white">
                  <div class="card-body">
                    <img src="{{asset('admin/assets/images/dashboard/circle.svg')}}" class="card-img-absolute" alt="circle-image" />
                    <h4 class="font-weight-normal mb-3">Tribe Category Recipe<i class="mdi mdi-folder-open mdi-24px float-end"></i>
                    </h4>
                    <h2 class="mb-5">{{ $tribeCount }}</h2>
                  </div>
                </div>
              </div>
              <div class="col-md-4 stretch-card grid-margin">
                <div class="card bg-gradient-info card-img-holder text-white">
                  <div class="card-body">
                    <img src="{{asset('admin/assets/images/dashboard/circle.svg')}}" class="card-img-absolute" alt="circle-image" />
                    <h4 class="font-weight-normal mb-3">Recipes<i class="mdi mdi-pencil mdi-24px float-end"></i>
                    </h4>
                    <h2 class="mb-5">{{ $recipeCount }}</h2>
                  </div>
                </div>
              </div>
              <div class="col-md-4 stretch-card grid-margin">
                <div class="card bg-gradient-success card-img-holder text-white">
                  <div class="card-body">
                    <img src="{{asset('admin/assets/images/dashboard/circle.svg')}}" class="card-img-absolute" alt="circle-image" />
                    <h4 class="font-weight-normal mb-3">Visitors Online <i class="mdi mdi-account mdi-24px float-end"></i>
                    </h4>
                    <h2 class="mb-5">{{ $visitorCount }}</h2>
                    
                  </div>
                </div>
              </div>
            </div>
            
            <div class="row">
              <div class="col-12 grid-margin">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Recent Comments</h4>
                    <div class="table-responsive">
                    <table class="table">
    <thead>
        <tr>
            <th>Assignee</th>
            <th>Subject</th>
            <th>Status</th>
            <th>Date</th>
            <th style="text-align:center;">Action</th>
        </tr>
    </thead>
    <tbody>

        @forelse ($unreadComments as $comment)
      <tr id="comment-{{ $comment->id }}">
    <td>{{ $comment->name }}</td>
    <td>{{ $comment->subject }}</td>
    <td>
        <label class="badge badge-gradient-warning">UNREAD</label>
    </td>
    <td>{{ $comment->created_at->format('M d, Y') }}</td>
    <td>
        <button class="btn btn-primary btn-sm read-btn"
            data-id="{{ $comment->id }}"
            data-name="{{ $comment->name }}"
            data-email="{{ $comment->email }}"
            data-subject="{{ $comment->subject }}"
            data-message="{{ $comment->message }}">
            Read
        </button>
    </td>
</tr>

        @empty

        <tr>
            <td colspan="5" class="text-center text-muted">No unread comments</td>
        </tr>

        @endforelse

    </tbody>
</table>

<!--modal-->
<div class="modal fade" id="readModal" tabindex="-1" aria-hidden="true">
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
document.querySelectorAll('.read-btn').forEach(button => {
    button.addEventListener('click', function() {

        const commentId = this.dataset.id;

        // Fill modal
        document.getElementById('modalName').textContent = this.dataset.name;
        document.getElementById('modalEmail').textContent = this.dataset.email;
        document.getElementById('modalSubject').textContent = this.dataset.subject;
        document.getElementById('modalMessage').textContent = this.dataset.message;

        // Show modal
        let modal = new bootstrap.Modal(document.getElementById('readModal'));
        modal.show();

        // Send request to mark as READ
        fetch(`/comments/read/${commentId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.success){
                // Remove the row from table
                const row = document.getElementById(`comment-${commentId}`);
                if(row) row.remove();

                // -----------------------
                // Update navbar dropdown
                // -----------------------
                const dropdownItem = document.querySelector(`#navbar-comment-${commentId}`);
                if(dropdownItem) dropdownItem.remove();

                // Update unread count badge
                let badge = document.querySelector('.count-symbol.bg-warning');
                if(badge){
                    let count = parseInt(badge.textContent) - 1;
                    if(count > 0){
                        badge.textContent = count;
                    } else {
                        badge.remove();
                    }
                }
            }
        })
        .catch(error => console.error('Error:', error));
    });
});
</script>






                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>