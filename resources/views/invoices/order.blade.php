<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Invoice #{{ $order->id }}</title>
  <style>
    body { font-family: Arial, sans-serif; }
    .container { width: 800px; margin: 0 auto; }
    .header { display: flex; justify-content: space-between; align-items: center; }
    .title { font-size: 22px; font-weight: bold; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ddd; padding: 8px; }
    th { background: #f5f5f5; text-align: left; }
    .text-right { text-align: right; }
    .mt-2 { margin-top: 8px; }
    .mt-4 { margin-top: 16px; }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <div class="title">Invoice Sewa Mainan</div>
      <div>#{{ $order->id }}</div>
    </div>
    <div class="mt-2">
      <div><strong>Nama:</strong> {{ $order->user->nama ?? $order->user->email }}</div>
      <div><strong>Tanggal Mulai:</strong> {{ $order->start_date }}</div>
      <div><strong>Tanggal Selesai:</strong> {{ $order->end_date }}</div>
      <div><strong>Status Order:</strong> {{ $order->status }}</div>
    </div>

    <table class="mt-4">
      <thead>
        <tr>
          <th>Item</th>
          <th>Jenis</th>
          <th>Qty</th>
          <th>Harga</th>
          <th>Subtotal</th>
        </tr>
      </thead>
      <tbody>
        @php $subtotal = 0; @endphp
        @foreach($order->items as $it)
          @php
            $name = $it->toy ? $it->toy->nama : ($it->rentalPackage->name ?? '');
            $jenis = $it->toy ? 'Mainan' : 'Paket';
            $itemSubtotal = $it->price * $it->quantity;
            $subtotal += $itemSubtotal;
          @endphp
          <tr>
            <td>{{ $name }}</td>
            <td>{{ $jenis }}</td>
            <td>{{ $it->quantity }}</td>
            <td class="text-right">Rp {{ number_format($it->price, 0, ',', '.') }}</td>
            <td class="text-right">Rp {{ number_format($itemSubtotal, 0, ',', '.') }}</td>
          </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr>
          <th colspan="4" class="text-right">Total</th>
          <th class="text-right">Rp {{ number_format($order->total_price, 0, ',', '.') }}</th>
        </tr>
      </tfoot>
    </table>

    <div class="mt-4">
      <div><strong>Pembayaran:</strong></div>
      <ul>
        @forelse($payments as $p)
          <li>{{ $p->method }} - Rp {{ number_format($p->amount, 0, ',', '.') }} ({{ $p->status }}) {{ $p->paid_at ? 'pada '.$p->paid_at : '' }}</li>
        @empty
          <li>Belum ada pembayaran</li>
        @endforelse
      </ul>
    </div>
  </div>
</body>
</html>
