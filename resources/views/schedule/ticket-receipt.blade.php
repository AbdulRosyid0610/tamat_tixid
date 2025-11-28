@extends('templates.app')

@section('content')
<div class="card w-50 d- block mx-auto my-5 p-4">
    <div class="card body">
        <a href="{{route('tickets.pdf', $ticket->id ) }}" class="btn btn-seconadary">unduh (.pdf) </a>
        {{-- looping beerdasarkan jumlah kursi yang dipilih --}}
        <h3 class="text-right"><b>{{
            $ticket->schedule->cinema->name}}</b></h3>
        @foreach ($ticket->rows_of_seaats as $kursi )
        <div class="w-100">
            <div class="text-right"><b>{{$ticket->schedule->cinema->name}}</b></div>
            <hr>
            <b>{{$ticket->schedule->movie->title}}</b>
            <P>tanggal : {{\carbon\carbon::parse($ticket->ticketPayment->booked_date)->format('d f , y')}}</p>
            <p>waktu : {{\carbon\carbon::parse($ticket->hour)->format('h:i')}}</p>
            <p>kursi : {{$kursi}}</p>
            <p>Harga tiket :{{number_format ($ticket->schedule->price,0,',','.')}}</p>
            </div>
            @endforeach
    </div>
</div>
@endsection