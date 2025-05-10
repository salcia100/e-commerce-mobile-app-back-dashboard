<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>👩‍💼 Avatar List</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAvatarModal">Add Avatar</button>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle text-center shadow-sm rounded">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($avatars as $avatar)
                <tr>
                    <td>{{ $avatar->id }}</td>
                    <td>
                        <img src="{{ $avatar->image_path ?? asset('storage/avatars/profile.jpg') }}"
                             alt="Avatar" width="50" height="50" class="rounded-circle">
                    </td>
                    <td>{{ $avatar->created_at->format('d/m/Y') }}</td>
                    <td>
                        <button class="btn btn-primary btn-sm" onclick='openUpdateAvatarModal({{ $avatar->id }})'>Update</button>
                        <button class="btn btn-danger btn-sm" onclick="openDeleteAvatarModal({{ $avatar->id }})">Delete</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Update Avatar Modal -->
<div class="modal fade" id="updateAvatarModal" tabindex="-1" aria-labelledby="updateAvatarModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateAvatarModalLabel">Update Avatar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="updateAvatarForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" id="avatar_id">
                    <div class="mb-3">
                        <label for="update_image" class="form-label">Image</label>
                        <input class="form-control" type="file" id="update_image" name="image" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete Avatar Modal -->
<div class="modal fade" id="deleteAvatarModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm suppression</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this avatar?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteAvatarBtn">Delete</button>
            </div>
        </div>
    </div>
</div>

<!-- Add Avatar Modal -->
<div class="modal fade" id="addAvatarModal" tabindex="-1" aria-labelledby="addAvatarModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addAvatarModalLabel">Add Avatar</h5>
               
            </div>
            <div class="modal-body">
                <form id="addAvatarForm" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="add_image" class="form-label">Image</label>
                        <input class="form-control" type="file" id="add_image" name="image" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-primary">Add</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let avatarIdToDelete = null;
    let avatarIdToUpdate = null;

    function openUpdateAvatarModal(avatarId) {
        //document.getElementById('avatar_id').value = avatar.id;
        avatarIdToUpdate = avatarId;
        const modal = new bootstrap.Modal(document.getElementById('updateAvatarModal'));
        modal.show();
    }

    function openDeleteAvatarModal(avatarId) {
        avatarIdToDelete = avatarId;
        const modal = new bootstrap.Modal(document.getElementById('deleteAvatarModal'));
        modal.show();
    }

    document.getElementById('updateAvatarForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch(`/api/avatars/update/${avatarIdToUpdate}`, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) throw new Error('Failed to update avatar');
            return response.json();
        })
        .then(data => {
            alert(data.message || 'Avatar updated successfully');
            bootstrap.Modal.getInstance(document.getElementById('updateAvatarModal')).hide();
            location.reload();
        })
        .catch(error => {
            console.error(error);
            alert('Error: ' + error.message);
        });
    });

    document.getElementById('confirmDeleteAvatarBtn').addEventListener('click', function () {
        if (!avatarIdToDelete) return;

        fetch(`/api/avatars/${avatarIdToDelete}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Failed to delete avatar');
            return response.json();
        })
        .then(data => {
            alert('Avatar deleted successfully');
            location.reload();
        })
        .catch(error => {
            console.error(error);
            alert('Error: ' + error.message);
        });
    });

    document.getElementById('addAvatarForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('/api/avatars/add', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) throw new Error('Failed to add avatar');
            return response.json();
        })
        .then(data => {
            alert('Avatar added successfully');
            bootstrap.Modal.getInstance(document.getElementById('addAvatarModal')).hide();
            location.reload();
        })
        .catch(error => {
            console.error(error);
            alert('Error: ' + error.message);
        });
    });
</script>
@endpush
