
@push('styles')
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
@endpush
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>📦 Products</h2>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle text-center shadow-sm rounded">
      <thead>
        <tr>
          <th>ID</th>
          <th>Title</th>
          <th>description</th>
            <th>Image</th>
            <th>Price</th>
            <th>Category</th>
            <th>Stock</th>
            <th>Rating</th>
            <th>Color</th>
            <th>vendor</th>
          <th>Creation date</th>
          <th>status</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($products as $product)
          <tr>
            <td>{{ $product->id }}</td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->description }}</td>
            <td>
                <img src="{{ $product->image ?? asset('storage/avatars/profile.jpg') }}"  alt="Avatar" width="75" height="80" style="border-radius: 1%;">
            </td>
            <td>{{ $product->price }}</td>
            <td>{{ $product->category->name }}</td>
            <td>{{ $product->stock }}</td>
            <td>{{ $product->rating }}</td>
            <td>{{ $color = is_array($product->color) ? $product->color[0] : trim($product->color, '[]"')}}
                <div title="{{ $color }}" style="width: 20px; height: 20px; border-radius: 50%; background-color: {{ $color }}; margin: auto; border: 1px solid #ccc;"></div>
            </td>
            <td>{{ $product->user->name}}</td>
            <td>{{ $product->created_at->format('d/m/Y') }}</td>
            <td>{{ $product->status }}</td>
            <td>
                @if($product->status === 'pending')
                    <button class="btn btn-primary btn-sm" onclick="Approve({{ $product->id }})">Approve</button>
                    <button class="btn btn-danger btn-sm" onclick="Reject({{ $product->id }})">Reject</button>
                @endif
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
</div>
<script>
    function Approve(ProductId) {
    fetch(`/api/admin/product/${ProductId}/approve`, {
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
function Reject(ProductId) {
    fetch(`/api/admin/product/${ProductId}/reject`, {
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

