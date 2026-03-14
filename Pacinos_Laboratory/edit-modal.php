<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="editModalLabel">Edit User</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      
      <div class="modal-body">
        <form id="update_data" enctype="multipart/form-data">
          <input type="hidden" name="id" id="edit_id">

          <div class="mb-3">
            <label class="form-label">Name:</label>
            <input type="text" name="name" id="edit_name" class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label">Email address:</label>
            <input type="email" name="email" id="edit_email" class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label">Phone:</label>
            <input type="text" name="phone" id="edit_phone" class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label">Address:</label>
            <input type="text" name="address" id="edit_address" class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label">Image:</label>
            <input type="file" name="image" id="edit_image" class="form-control">
            <img id="current_image" src="" alt="Current Image" class="img-fluid mt-2">
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Save changes</button>
          </div>
        </form>
      </div>

    </div>
  </div>
</div>
