<!-- Include Bootstrap CSS (in the <head>) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        .avatar-option input:checked + img {
          border-color: #0d6efd; /* bleu bootstrap */
          box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.5);
        }

        .avatar-img {
          width: 60px;
          height: 60px;
          cursor: pointer;
          object-fit: cover;
          transition: 0.3s;
        }

        .avatar-img:hover {
          transform: scale(1.05);
        }
    </style>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>👤 List of users</h2>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addUserModal">Add user</button> <!-- add user modal -->
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle text-center shadow-sm rounded">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Avatar</th>
          <th>Creation date</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($users as $user)
          <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>
                <img src="{{ optional($user->avatar)->image_path ?? asset('storage/avatars/profile.jpg') }}"  alt="Avatar" width="50" height="50" style="border-radius: 50%;">
            </td>
            <td>{{ $user->created_at->format('d/m/Y') }}</td>
            <td>
                <button class="btn btn-primary btn-sm">View</button>
                <button class="btn btn-danger btn-sm" onclick="openDeleteModal({{ $user->id }})">Delete</button> <!-- delete user modal -->
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
</div>


<!-- delete user modal-->
<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-labelledby="deleteUserLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="deleteUserLabel">Confirm suppression</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
            Are you sure you want to delete this user?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
        </div>
      </div>
    </div>
</div>

<!-- script to open delete user modal -->
<script>
    let userIdToDelete = null;
    function openDeleteModal(userId) {
    userIdToDelete = userId;
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteUserModal'));
    deleteModal.show();
  }

  document.getElementById('confirmDeleteBtn').addEventListener('click', function () {
    if (!userIdToDelete) return;

    fetch(`/api/users/delete/${userIdToDelete}`, {
      method: 'DELETE',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      }
    })
    .then(response => {
      if (!response.ok) throw new Error('Erreur de suppression');
      return response.json();
    })
    .then(data => {
      alert('Utilisateur supprimé avec succès');
      location.reload();
    })
    .catch(error => {
      console.error(error);
      alert('Erreur lors de la suppression '+ error.message);   });
  });
</script>


  <!-- addUserModal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Ajouter un utilisateur</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form id="registerForm">
                <div class="mb-3">
                  <label for="name" class="form-label">Name</label>
                  <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-3 position-relative">
                  <label for="password" class="form-label">password</label>
                  <input type="password" class="form-control" id="password" name="password" required>
                  <i class="bi bi-eye-slash toggle-password" data-target="#password" style="position:absolute; top:38px; right:15px; cursor:pointer;"></i>
                </div>
                <div class="mb-3 position-relative">
                    <label for="password" class="form-label">password_confirmation</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                    <i class="bi bi-eye-slash toggle-password" data-target="#password_confirmation" style="position:absolute; top:38px; right:15px; cursor:pointer;"></i>
                </div>
                <div class="mb-3">
                    <label class="form-label">Choose an avatar</label>
                    <div class="d-flex flex-wrap gap-3">
                      @foreach ($avatars as $avatar)
                        <label class="avatar-option position-relative">
                          <input type="radio"  name="avatar_id" value="{{ $avatar->id }}" class="d-none" required>
                          <img src="{{ $avatar->image_path }}" alt="Avatar #{{ $avatar->id }}" class="avatar-img rounded-circle border border-2">
                        </label>
                      @endforeach
                    </div>
                  </div>
                <button type="submit" class="btn btn-primary">Add</button>
              </form>
        </form>
      </div>
    </div>
</div>

<script>
    document.getElementById('registerForm').addEventListener('submit', function(e) {
      e.preventDefault(); // empêche l'envoi classique du formulaire
      const selectedAvatar = document.querySelector('input[name="avatar_id"]:checked');
      const formData = {
        name: document.getElementById('name').value,
        email: document.getElementById('email').value,
        password: document.getElementById('password').value,
        password_confirmation:document.getElementById('password_confirmation').value,
        avatar_id: selectedAvatar ? selectedAvatar.value : null
      };

      fetch('api/auth/register', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
        body: JSON.stringify(formData)
      })
      .then(response => {
        if (!response.ok) {
          return response.json().then(err => { throw err });
        }
        return response.json();
      })
      .then(data => {
        alert('Utilisateur enregistré avec succès !');
        // Close the modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('addUserModal'));
        modal.hide();

        // Refresh the page
        location.reload();
      })
      .catch(error => {
        console.error('Erreur API :', error);
        alert('Erreur : ' + (error.message || 'vérifiez vos données'));
      });
    });
</script>

<!-- gère le clic eye icon -->
<script>
    document.querySelectorAll('.toggle-password').forEach(icon => {
      icon.addEventListener('click', function () {
        const input = document.querySelector(this.getAttribute('data-target'));
        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
        input.setAttribute('type', type);
        this.classList.toggle('bi-eye');
        this.classList.toggle('bi-eye-slash');
      });
    });
  </script>


<!-- Include Bootstrap JS (before closing </body> tag) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>


