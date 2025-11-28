@extends('templates.app')

@section('content')
      <div class="container card my-5 p-4" style="margin-bottom: 10% | inportant">
        <div class="card-body">
            <b>{{ $schedule['cinema']['name'] }}</b>
            <b> {{ \Carbon\Carbon::now()->format('d, M, Y') }} || {{ $hour }}</b>
            <br>
            {{--mengambil tgl hari ini : carbon::now()--}}
            <div class="d-flex justify-content-center mt-3">
                <div class="row w-50">
                    <div class="col-4 d-flex">
                        <div style="width: 25px; height: 25px; background: #112624; border-radius: 50%;"></div>
                        <p class="ms-2">Kursi Kosong</p>
                    </div>
                    <div class="col-4 d-flex">
                        <div style="width: 25px; height: 25px; background: #eaeaea; border-radius: 50%;"></div>
                        <p class="ms-2">Kursi Terjual</p>
                    </div>
                    <div class="col-4 d-flex">
                        <div style="width: 25px; height: 25px; background: #3e85ef; border-radius: 50%;"></div>
                        <p class="ms-2">Kursi Dipilih</p>
                    </div>
                </div>
            </div>
            {{--baris untuk membuat baris A-H--}}
            @php
                $row = range('A', 'H');
                $col = range(1, 16);
            @endphp
            @foreach ($row as $baris)
            <div class="d-flex justify-content-center my-1">
                {{--looping untuk buat kursi si saru baris--}}
                @foreach ($col as $kursi)
                {{--jka kursi no 7 tambahkan spae koosng untuk jalan--}}
                    @if ($kursi == 6){{--harusnya 7--}}
                        <div style="width: 35px;"></div>
                    @endif
                    @if ($kursi == 17)
                        <div style="width: 35px;"></div>;
                    @endif
                    @php
                       $seats = $baris . '.' . $kursi;
                    @endphp
                    @if (in_array($seats, $seatsFormat))
                    {{-- muncul a-1 1-2 dst--}}
                        <div style="background: #eaea; border-radius: 10px; width: 45px; height: 45px; cursor: pointer" class="p-2 mx-1 text-white" onclick="selectedSeat('{{ $schedule->price }}', '{{$baris}}','{{$kursi}}', this )">
                            <span style="font-size: 12px">{{ $baris }}-{{ $kursi }}</span>
                        </div>
                    @else
                     <div style="background: #112624; border-radius: 10px; width: 45px; height: 45px; cursor: pointer" class="p-2 mx-1 text-white" onclick="selectedSeat('{{ $schedule->price }}', '{{$baris}}', '{{$kursi}}', this)">
                        <span style="font-size: 12px">{{ $baris }}-{{ $kursi }}</span>
                    </div>
                    @endif
                @endforeach
            </div>

            @endforeach
        </div>
      </div>

      <div class="w-100 p-2 bg-light text-center" id="wrapBtn">
         <b class="text-center p-3">Layar Bioskop</b>
         <div href="javascript::void(0)" style="color: black; font-weight: bold; cursor:not-allowed" class="w-100 text-center" id="btnOrder">Ringkasan Pemesanan</div>
         <div class="row" style="border: 1px solid #d1d1d1">
            <div class="col-6 text-center" style="border: 1px solid #d1d1d1">
            <p>Total Harga</p>
            <h5 id="totalPrice">Rp. -</h5>
         </div>
         <div class="col-6 text-center" style="border: 1px solid #d1d1d1">
            <p>Kursi Dipilih</p>
            <h5 id="selectedSeat">-</h5>
         </div>
      </div>
      {{--menyimapan valou yg d perlukan  untuk aksi pemesanan--}}
      <input type="hidden" name="user_id" value="{{ Auth::user()->id }}" id="user_id">
      <input type="hidden" name="schedule_id" value="{{ $schedule->id }}" id="schedule_id">
      <input type="hidden" name="hour" value="{{ $hour }}" id="hour">
@endsection

@push('script')
      <script>
        // array data ursi yg udhh di pilih
         let seats = [];
         let totalPriceData = null
         function selectedSeat(price, row, col, el) {
            //membuat a-1 sesusai row dan col  yg dipilih
            let seatItem = row + "-" + col;
            //cek pakahkurs ni ud ada di array
            let indexSeat = seats.indexOf(seatItem);
            //jika ada akan muncul indexnya jka ga ada -1
            if (indexSeat == -1) {
                //klo g ad simpen kursi di array
                seats.push(seatItem);
                //kasi warna biru muda ke elemnt yg d pilih
                el.style.background = "#3e85ef";
            } else {
                //klo ada di array artinya klikkli ini untuk membatalkan pilihan (kli ke 2 pd kursi)
                seats.splice(indexSeat, 1);  //hps item dari array
                //kembalikan warna ke biru tua
                el.style.background ="#112624";
            }
            //menghitung total haga sesuai kuri yg dipilih
            let totalPrice = price * (seats.length);//seats.lenght :jumlah item array
            totalPriceData = totalPrice;
            let totalPriceEl = document.querySelector("#totalPrice");
            totalPriceEl.innerText = "Rp " + totalPrice;
            //memunculan daftar kursi yg diopilih
            let selectedSeatsEl = document.querySelector("#selectedSeat ");
            //seats.join(", ")menngubah array jd strinhg di pishkan dengan tanda tertenntu
            selectedSeatsEl.innerText = seats.join(", ");

            //jia seatsnyalebih dari /sama dengan1 akgtifkan orderan dan tambah fungsi onclik untuk proses data tiket
            let btnOrder = document.querySelector('#btnOrder');

            if (seats.length > 0) {
                btnOrder.style.background= '#112624';
                btnOrder.style.color= 'white';
                btnOrder.style.cursor= 'pointer';
                btnOrder.onclick = createTicketData;
            } else {
                btnOrder.style.background= '';
                btnOrder.style.color= '';
                btnOrder.style.cursor= '';
                btnOrder.onclick = null;
            }

         }

        function createTicketData() {
            // ajax  asynchronus javascrivt and xml, jkamau akses data ke server melalui js enggunakan method ajax ({}). bisa d gunaakna melalui jquery
            $.ajax({
                url:"{{ route('tickets.store')}}",//routing utuk akses data
                method:"POST",//httpmethod
                data: { //data yg akan d kirim di kirim melalui request
                    _token: "{{ csrf_token() }}", //CSRF token
                    user_id: $("#user_id").val(),
                    schedule_id: $("#schedule_id").val(),
                    rows_of_seaats: seats,
                    quantity: seats.length,
                    total_price: totalPriceData,
                    hour: $("#hour").val()
                },
                success: function(response) {
                    // console.log(response)
                    //jikaberhasil menambahkan data arahkan halaman ke tiket order(ringkasan order)
                    //respone:message  dan data
                    let ticketId = response.data.id;
                    window.location.href = `/tickets/${ticketId}/order`;
                },
                error: function(message) {
                    console.log(message)
                    alert("Terjasi kesalahan dalam membuat data tiket!");
                }
            })
         }
      </script>
@endpush