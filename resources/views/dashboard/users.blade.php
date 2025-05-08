<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Users Management</title>

    <!-- Bootstrap CSS (optional if already included elsewhere) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
        .avatar-option input:checked+img {
            border-color: #0d6efd;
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
</head>

<body>

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>👤 List of users</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">Add user</button>
    </div>

    <!-- User Table -->
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle text-center shadow-sm rounded">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Avatar</th>
                    <th>Creation date</th>
                    <th>Verification Request Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <img src="{{ optional($user->avatar)->image_path ?? asset('storage/avatars/profile.jpg') }}"
                                alt="Avatar" width="50" height="50" class="rounded-circle">
                        </td>
                        <td>{{ $user->created_at->format('d/m/Y') }}</td>
                        <td>
                            @if ($user->verification_request_date)
                                {{ $user->verification_request_date->format('Y-m-d H:i:s') }}
                            @else
                                <span class="text-muted">Not Requested</span>
                            @endif
                        </td>
                        <td>
                            @if ($user->verification_request_date && !$user->is_verified_seller)
                                <span class="badge bg-warning text-dark">
                                    <i class="bi bi-exclamation-triangle-fill"></i> Pending
                                </span>
                            @elseif ($user->is_verified_seller)
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle-fill"></i> Verified
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    <i class="bi bi-x-circle-fill"></i> Not Requested
                                </span>
                            @endif
                        </td>

                        <td>
                            @if (!$user->is_verified_seller)
                                <button class="btn btn-secondary btn-sm"
                                    onclick="Enable({{ $user->id }})">Enable</button>
                            @else
                                <button class="btn btn-secondary btn-sm"
                                    onclick="Disable({{ $user->id }})">Disable</button>
                            @endif
                            <button class="btn btn-info btn-sm toggle-Userdetails" data-id="{{ $user->id }}">View</button>
                            <button class="btn btn-danger btn-sm"
                                onclick="openDeleteUserModal({{ $user->id }})">Delete</button>
                        </td>
                    </tr>
                    <!-- Hidden collapsible content in second row -->
              <tr class="details-row" id="Userdetails-{{ $user->id }}" style="display: none;">
                <td colspan="8">
                  <div class="p-3 bg-light">
                    <h6 class="text-start">details</h6>
                    <table class="table table-sm table-striped table-bordered mt-2">
                      <thead class="table-light">
                        <tr>
                          <th>total produts</th>
                          <th>total sales</th>
                          <th>income(€)</th>
                          <th>completed orders</th>
                          <th>Score</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                            <td>{{$user->products->count()}}</td>
                            @php $totalSales = 0;
                            foreach ($user->products as $product)
                            $totalSales += $product->orderItems->count();
                            @endphp
                            <td>{{ $totalSales }}</td>
                            @php $revenue = 0;
                            foreach ($user->products as $product) {
                                $revenue += $product->price * $product->orderItems->count();
                            }
                            @endphp
                            <td>{{ $revenue }}</td>
                            @php
                            $completedOrders = 0;
                            foreach ($user->products as $product) {
                                foreach ($product->orderItems as $orderItem) {
                                    if ($orderItem->order->status === 'COMPLETED') {
                                        $completedOrders++;
                                    }
                                }
                            }
                            @endphp
                            <td>{{ $completedOrders }}</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </td>
              </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <script>
        document.querySelectorAll('.toggle-Userdetails').forEach(button => {
          button.addEventListener('click', () => {
            const userId = button.getAttribute('data-id');
            const detailsRow = document.getElementById('Userdetails-' + userId);

            if (detailsRow.style.display === 'none') {
              detailsRow.style.display = 'table-row';
              button.textContent = 'hide';
            } else {
              detailsRow.style.display = 'none';
              button.textContent = 'View';
            }
          });
        });
      </script>
    <script>
        function Enable(user) {
            fetch(`/api/verify-seller/${user}`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                    location.reload(); // Reload to update the status
                })
                .catch(error => {
                    console.error(error);
                    alert('Erreur: ' + error.message);
                });
        }

        function Disable(user) {
            fetch(`/api/unverify-seller/${user}`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                    location.reload(); // Reload to update the status
                })
                .catch(error => {
                    console.error(error);
                    alert('Erreur: ' + error.message);
                });
        }
    </script>



    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add a User</h5>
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
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                            <i class="bi bi-eye-slash toggle-password" data-target="#password"
                                style="position:absolute; top:38px; right:15px; cursor:pointer;"></i>
                        </div>
                        <div class="mb-3 position-relative">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="password_confirmation"
                                name="password_confirmation" required>
                            <i class="bi bi-eye-slash toggle-password" data-target="#password_confirmation"
                                style="position:absolute; top:38px; right:15px; cursor:pointer;"></i>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Choose an Avatar</label>
                            <div class="d-flex flex-wrap gap-3">
                                @foreach ($avatars as $avatar)
                                    <label class="avatar-option position-relative">
                                        <input type="radio" name="avatar_id" value="{{ $avatar->id }}"
                                            class="d-none" required>
                                        <img src="{{ $avatar->image_path }}" alt="Avatar #{{ $avatar->id }}"
                                            class="avatar-img rounded-circle border border-2">
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Add</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Register Form Script -->
    <script>
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const selectedAvatar = document.querySelector('input[name="avatar_id"]:checked');
            const formData = {
                name: document.getElementById('name').value,
                email: document.getElementById('email').value,
                password: document.getElementById('password').value,
                password_confirmation: document.getElementById('password_confirmation').value,
                avatar_id: selectedAvatar ? selectedAvatar.value : null
            };

            fetch('api/auth/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(formData)
                })
                .then(response => {
                    if (!response.ok) return response.json().then(err => {
                        throw err
                    });
                    return response.json();
                })
                .then(() => {
                    alert('User registered successfully!');
                    bootstrap.Modal.getInstance(document.getElementById('addUserModal')).hide();
                    location.reload();
                })
                .catch(error => {
                    console.error('API Error:', error);
                    alert('Error: ' + (error.message || 'Please check your input'));
                });
        });
    </script>

    <!-- Password Toggle -->
    <script>
        document.querySelectorAll('.toggle-password').forEach(icon => {
            icon.addEventListener('click', function() {
                const input = document.querySelector(this.getAttribute('data-target'));
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);
                this.classList.toggle('bi-eye');
                this.classList.toggle('bi-eye-slash');
            });
        });
    </script>
    <!-- Delete Category Modal -->
    <div class="modal fade" id="deleteUserModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this user?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteUserBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

        <script>
            let userIDToDelete = null;

            function openDeleteUserModal(userID) {
                userIDToDelete = userID;
                const deleteModal = new bootstrap.Modal(document.getElementById('deleteUserModal'));
                deleteModal.show();
            }

            document.getElementById('confirmDeleteUserBtn').addEventListener('click', function() {
                if (!userIDToDelete) return;

                fetch(`api/users/delete/${userIDToDelete}`, {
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
                        alert('User successfully deleted');
                        location.reload();
                    })
                    .catch(error => {
                        console.error(error);
                        alert('Error ' + error.message);
                    });
            });
        </script>
    @endpush


</body>

</html>
