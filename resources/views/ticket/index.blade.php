@extends('templates.app')
@section('content')
    <div class="container card my-5 p-4">
        <div class="card-body">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane"
                        type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">Tiket Aktif</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-tab-pane"
                        type="button" role="tab" aria-controls="profile-tab-pane"
                        aria-selected="false">Tiket Kadaluarsa</button>
                </li>
            </ul>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab"
                    tabindex="0"><h5 class="my-4">Data Tiket Aktif, {{ Auth::user()->name }}</h5>
                    <div class="d-flex flex-wrap">
                        {{-- @php
                            dd($ticketActive)
                        @endphp --}}
                        @foreach ($ticketActive as $ticket)
                        {{-- @php
                            dd($ticket)
                        @endphp --}}
                            <div class="w-25 me-4 p-4" style="border: 1px solid #eaeaea; border-radius: 5px">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <b>{{ $ticket['schedule']['cinema']['name'] }}</b>
                                    </div>
                                    <div>
                                        <h5 class="m-0">STUDIO</h5>
                                    </div>
                                </div>
                                <hr>
                                <div class="ticket-body text-start">
                                    <b class="ticket-title mb-1">{{ $ticket['schedule']['movie']['title']}}</b>
                                    <br>
                                    <div class="ticket-details">
                                        <small class="text-success">Tanggal : {{ \Carbon\Carbon::parse($ticket['ticketPayment']['booked_date'])->format('d F, Y') }}</small>
                                        <br>
                                        <br>
                                        <small>Waktu : {{ \Carbon\Carbon::parse($ticket['hour'])->format('H:i') }}</small>
                                        <br>
                                        <br>
                                        <small>Kursi : {{ implode(',', $ticket['rows_of_seaats']) }}</small>
                                        <br>
                                        <br>
                                        @php
                                            $price = $ticket['total_price'] + $ticket['service_fee'];
                                        @endphp
                                        <small>Harga Bayar : </small> Rp. {{ number_format($price,0,',','.') }}
                                        <br>
                                        <br>
                                    </div>
                                    <a href="{{ route('tickets.pdf', $ticket->id) }}" class="btn btn-secondary">Unduh</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>    
    </div>
@endsection