@extends('admin.layout')
@section('title','Rezervimet — Gashi')
@section('content')
<div class="admin-heading"><div><p class="eyebrow dark">MENAXHIMI</p><h1>Rezervimet</h1></div></div>
<section class="admin-table-card"><div class="table-wrap"><table><thead><tr><th>#</th><th>Klienti</th><th>Automjeti</th><th>Datat</th><th>Shuma</th><th>Statusi</th><th>Veprime</th></tr></thead><tbody>@foreach($bookings as $booking)<tr><td>#{{ $booking->id }}</td><td><strong>{{ $booking->customer->first_name }} {{ $booking->customer->last_name }}</strong><br><small>{{ $booking->customer->phone }}</small></td><td>{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</td><td>{{ $booking->start_date->format('d.m.Y') }} – {{ $booking->end_date->format('d.m.Y') }}</td><td>{{ number_format($booking->total_price,0) }}€</td><td><span class="status {{ $booking->status }}">{{ $booking->status }}</span></td><td><a class="table-link" href="{{ route('admin.bookings.show',$booking) }}">Detaje</a></td></tr>@endforeach</tbody></table></div><div class="pagination">{{ $bookings->links() }}</div></section>
@endsection
