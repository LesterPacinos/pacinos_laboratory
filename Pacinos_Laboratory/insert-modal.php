<div class="modal fade" id="insertModal" tabindex="-1" aria-labelledby="insertModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="insertModalLabel">Add New User</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      
      <div class="modal-body">
        <form id="insert_data" enctype="multipart/form-data">
          <div class="mb-3">
            <label class="form-label">Name:</label>
            <input type="text" name="name" id="insert_name" class="form-control">
          </div> 
          <div class="mb-3">
            <label class="form-label">Email address:</label>
            <input type="email" name="email" id="insert_email" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Phone:</label>
            <input type="text" name="phone" id="insert_phone" class="form-control">
          </div> 
          <div class="mb-3">
            <label class="form-label">Address:</label>
            <input type="text" name="address" id="insert_address" class="form-control">
          </div> 
          <div class="mb-3">
            <label class="form-label">Image:</label>
            <input type="file" name="image" id="insert_image" class="form-control">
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
