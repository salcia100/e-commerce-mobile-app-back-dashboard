<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">

        <h2 class="mb-4">🧾 Orders</h2>

        <div class="table-responsive">
          <table class="table table-bordered table-hover text-center align-middle bg-white shadow-sm">
            <thead class="table-light">
              <tr>
                <th>ID</th>
                <th>Client Name</th>
                <th>Phone</th>
                <th>Shipping Address</th>
                <th>Total Quantity</th>
                <th>Total Price($)</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($orders as $order)
              <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->name }}</td>
                <td>{{ $order->phone }}</td>
                <td>{{ $order->shipping_address}}</td>
                <td>{{ $order->total_quantity }}</td>
                <td>{{ $order->total_price }}</td>
                <td>
                    @if ($order->status == 'pending')
                        <span class="badge bg-warning">Pending</span>
                    @elseif ($order->status == 'completed')
                        <span class="badge bg-success">Completed</span>
                    @elseif ($order->status == 'canceled')
                        <span class="badge bg-danger">Canceled</span>
                    @elseif ($order->status == 'paid')
                        <span class="badge bg-info">Paid</span>
                    @elseif ($order->status == 'awaiting_delivery')
                        <span class="badge bg-primary">Awaiting_delivery</span>
                    @endif
                </td>
                <td>{{ $order->created_at->format('d/m/Y') }}</td>
                <!-- Trigger button in the first row -->
                <td>
                    <button
                      class="btn btn-sm btn-outline-primary toggle-details"
                      data-id="{{ $order->id }}">
                      View
                    </button>
                </td>
              </tr>
              <!-- Hidden collapsible content in second row -->
              <tr class="details-row" id="details-{{ $order->id }}" style="display: none;">
                <td colspan="8">
                  <div class="p-3 bg-light">
                    <h6 class="text-start">🛍️ Order items</h6>
                    <table class="table table-sm table-striped table-bordered mt-2">
                      <thead class="table-light">
                        <tr>
                          <th>Product Name</th>
                          <th>Quantity</th>
                          <th>Product Price(€)</th>
                          <th>Total Price(€)</th>
                          <th>vendor</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach ($order->orderItem as $item)
                        <tr>
                          <td>{{ $item->product->name }}</td>
                          <td>{{ $item->quantity }}</td>
                          <td>{{ number_format($item->product->price, 2) }}</td>
                          <td>{{ number_format($item->price, 2) }}</td>
                          <td>{{ $item->product->user->name }}</td>
                        </tr>
                        @endforeach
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
            const detailsRow = document.getElementById('details-' + orderId);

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

      </body>
      </html>
