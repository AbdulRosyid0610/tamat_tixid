<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Bukti pembelian tiket</title>
    <style>
        .wraper{
              width: 300
              display:block;
              margin:20 px auto;
              border:1px solid #eaeaea;
        }
    </style>
</head>
<body>
    <div class= "wrapper">
        @foreach($ticket['rows_of_seaats'] as $kursi)
        <div style="margin-bottom:10px">
            <b>{{$ticket['schedule']['cinema']['name']}}</b>
            <hr>
            <P>tanggal : {{\carbon\carbon::parse($ticket['ticket_payment']['booked_date'])->format('d f , y')}}</p>
            <p>waktu : {{\carbon\carbon::parse($ticket['hour'])->format('h:i')}}</p>
            <p>kursi : {{$kursi}}</p>
            <p>Harga tiket :{{number_format($ticket['schedule']['price'],0,',','.')}}</p>
        </div>
        @endforeach
    </div>
</body>
</html>