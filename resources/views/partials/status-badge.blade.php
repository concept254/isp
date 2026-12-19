@php
    $map = [
        'pending' => 'badge-amber', 'processing' => 'badge-blue', 'completed' => 'badge-green', 'cancelled' => 'badge-red',
        'open' => 'badge-amber', 'resolved' => 'badge-green', 'closed' => 'badge-grey',
        'new' => 'badge-amber', 'paid' => 'badge-green', 'unpaid' => 'badge-red', 'refunded' => 'badge-grey',
        'low' => 'badge-grey', 'normal' => 'badge-blue', 'high' => 'badge-amber', 'urgent' => 'badge-red',
    ];
@endphp
<span class="badge {{ $map[$status] ?? 'badge-grey' }} capitalize">{{ $status }}</span>
