<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Custom Orders</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <h2 class="mb-4">📝 Custom Orders</h2>

    <div class="table-responsive">
      <table class="table table-bordered table-hover text-center align-middle bg-white shadow-sm">
        <thead class="table-light">
          <tr>
            <th>ID</th>
            <th>Client ID</th>
            <th>Title</th>
            <th>Image</th>
            
            <th>Budget </th>
            <th>Status</th>
            <th>Created At</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($customOrders as $customorder)
          <tr>
            <td>{{ $customorder->id }}</td>
            <td>{{ $customorder->client_id }}</td>
            
            <td>{{ $customorder->title }}</td>
            <td>  <img src="{{ $customorder->image ?? asset('storage/avatars/profile.jpg') }}"  width="75" height="80" style="border-radius: 1%;"></td>
            
            <td>{{ number_format($customorder->budget, 2) }}</td>
            <td>
              @if ($customorder->status == 'waiting_for_vendor')
                  <span class="badge bg-primary">Waiting for Vendor</span>
              @elseif ($customorder->status == 'accepted_by_vendor')
                  <span class="badge bg-warning">Accepted by Vendor</span>
              @elseif ($customorder->status == 'confirmed')
                  <span class="badge bg-success">Confirmed</span>
              @elseif ($customorder->status == 'paid')
                  <span class="badge bg-info">Paid</span>
              @elseif ($customorder->status == 'shipped')
                  <span class="badge bg-secondary">Shipped</span>
              @elseif ($customorder->status == 'cancelled')
                  <span class="badge bg-danger">Cancelled</span>
              @else
                  <span class="badge bg-dark">Unknown</span>
              @endif
          </td>
            <td>{{ $customorder->created_at->format('d/m/Y') }}</td>
            <td>
              <button class="btn btn-sm btn-outline-primary toggle-details" data-id="{{ $customorder->id }}">
                View
              </button>
            </td>
          </tr>

          <!-- Hidden details row -->
          <tr class="details-row" id="Customdetails-{{ $customorder->id }}" style="display: none;">
            <td colspan="9">
              <div class="p-3 bg-light">
                <h6 class="text-start">🔍 Custom Details</h6>
                <table class="table table-sm table-bordered mt-2">
                  <thead class="table-light">
                    <tr>
                      <th>Description</th>
                      <th>Color</th>
                      <th>Quantity</th>
                      <th>Material</th>
                    </tr>
                  </thead>
                  <tbody>
                    
                    <tr>
                      <td>{{ $customorder->description }}</td>
                      <td>{{ $color = is_array($customorder->colors) ? $customorder->colors[0] : trim($customorder->colors, '[]"')}}
                        <div title="{{ $color }}" style="width: 20px; height: 20px; border-radius: 50%; background-color: {{ $color }}; margin: auto; border: 1px solid #ccc;"></div>
                    </td>
                      <td>{{ $customorder->quantity }}</td>
                      <td>{{ $customorder->materials }}</td>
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
  </div>

  <script>
    document.querySelectorAll('.toggle-details').forEach(button => {
      button.addEventListener('click', () => {
        const orderId = button.getAttribute('data-id');
        const detailsRow = document.getElementById('Customdetails-' + orderId);

        if (detailsRow.style.display === 'none') {
          detailsRow.style.display = 'table-row';
          button.textContent = 'Hide';
        } else {
          detailsRow.style.display = 'none';
          button.textContent = 'View';
        }
      });
    });
  </script>
</body>
</html>