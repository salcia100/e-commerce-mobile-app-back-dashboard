<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>🛍️ Catégories</h2>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addCategoryModal">Add category</button> 
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle text-center shadow-sm rounded">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
           <th>Image</th>
            <th>Parent category</th>
          <th>Creation date</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($categories as $category)
        <tr>
            <td>{{ $category->id }}</td>    
            <td>{{ $category->name }}</td>  
            <td>
                <img src="{{ $category->image ?? asset('storage/avatars/profile.jpg') }}"  alt="Avatar" width="75" height="80" style="border-radius: 1%;">
            </td>
            <td>{{ $category->parent_id ? $categories->find($category->parent_id)->name : 'none' }}</td> <!-- Display parent category name or "Aucune" if none -->

            <td>{{ $category->created_at->format('d/m/Y') }}</td>
            <td>
                
                <button class="btn btn-primary btn-sm" onclick='openUpdateModal(@json($category))'>Update</button>
                <button class="btn btn-danger btn-sm" onclick="openDeleteModal({{ $category->id }})">Delete</button> 
                
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
</div>
<!-- Update Category Modal -->
<div class="modal fade" id="updateCategoryModal" tabindex="-1" aria-labelledby="updateCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="updateCategoryModalLabel">Update Category</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="updateCategoryForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" id="category_id">
            <div class="mb-3">
              <label for="name" class="form-label">Name</label>
              <input type="text" class="form-control" id="name" name="name" required>
            </div>
  
            <div class="mb-3">
              <label for="parent_id" class="form-label">Main category</label>
              <select class="form-select" id="parent_id" name="parent_id">
                <option value="">Aucune (catégorie principale)</option>
                @foreach ($categories as $category)
                  <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
              </select>
            </div>
  
            <div class="mb-3">
              <label for="image" class="form-label">Image</label>
              <input class="form-control" type="file" id="image" name="image" accept="image/*">
            </div>
  
            <button type="submit" class="btn btn-primary">Update</button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <script>
    function openUpdateModal(category) {
        document.getElementById('category_id').value = category.id;
      document.getElementById('name').value = category.name;
      document.getElementById('parent_id').value = category.parent_id || '';


  
      const modal = new bootstrap.Modal(document.getElementById('updateCategoryModal'));
      modal.show();
    }
  
    document.getElementById('updateCategoryForm').addEventListener('submit', function(e) {
      e.preventDefault();
  
      const form = e.target;
      const formData = new FormData(form);
      const categoryId = document.getElementById('category_id').value;

      
  
      fetch(`api/categories/update/${categoryId}`, {
        method: 'Post',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: formData
      })
      .then(response => {
        if (!response.ok) throw new Error('Erreur de mise à jour');
        return response.json();
      })
      .then(data => {
        alert(data.message || 'Category successfully updated');
        bootstrap.Modal.getInstance(document.getElementById('updateCategoryModal')).hide();
        location.reload();
      })
      .catch(error => {
        console.error(error);
        alert('Erreur : ' + error.message);
      });
    });
  </script>





<!-- Delete Category Modal -->
<div class="modal fade" id="deleteCategoryModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Confirm suppression</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <p>Are you sure you want to delete this category?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger" id="confirmDeleteCategoryBtn">Delete</button>
        </div>
      </div>
    </div>
  </div>

  @push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
  
<script>
    let categoryIdToDelete = null;
    function openDeleteModal(categoryId) {
    categoryIdToDelete = categoryId;
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteCategoryModal'));
    deleteModal.show();
  }

  document.getElementById('confirmDeleteCategoryBtn').addEventListener('click', function () {
    if (!categoryIdToDelete) return;

    fetch(`api/categories/delete/${categoryIdToDelete}`, {
  method: 'DELETE',
  headers: {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
  }
})
    .then(response => {
      if (!response.ok) throw new Error('Erreur de suppression');
      return response.json();
    })
    .then(data => {
      alert('Category successfully deleted');
      location.reload();
    })
    .catch(error => {
      console.error(error);
      alert('Error '+ error.message);   });
  });
</script>

    
@endpush




<!-- addCategoryModal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addCategoryModalLabel">Add Category</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="addCategoryForm" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
              <label for="name" class="form-label">Name</label>
              <input type="text" class="form-control" id="name" name="name" required>
            </div>
  
            <div class="mb-3">
              <label for="parent_id" class="form-label">Main category</label>
              <select class="form-select" id="parent_id" name="parent_id">
                <option value="">Aucune (catégorie principale)</option>
                @foreach ($categories as $category)
                  <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
              </select>
            </div>
  
            <div class="mb-3">
              <label for="image" class="form-label">Image</label>
              <input class="form-control" type="file" id="image" name="image" accept="image/*">
            </div>
  
            <button type="submit" class="btn btn-primary">Add</button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <script>
    document.getElementById('addCategoryForm').addEventListener('submit', function(e) {
      e.preventDefault();
    
      const form = document.getElementById('addCategoryForm');
      const formData = new FormData(form);
    
      fetch('api/categories/add', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: formData
      })
      .then(response => {
        if (!response.ok) throw new Error('Erreur lors de l\'enregistrement');
        return response.json();
      })
      .then(data => {
        alert('Catégorie ajoutée avec succès !');
        const modal = bootstrap.Modal.getInstance(document.getElementById('addCategoryModal'));
        modal.hide();
        location.reload();
      })
      .catch(error => {
        console.error(error);
        alert('Erreur : ' + error.message);
      });
    });
    </script>
