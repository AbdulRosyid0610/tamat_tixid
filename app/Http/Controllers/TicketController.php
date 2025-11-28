<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Ticket;
use App\Models\TicketPayment;
use App\Models\Schedule;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\support\facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function showSeats($scheduleId, $hourId){
        $schedule = Schedule::where('id',$scheduleId)->with('cinema')->first();
        //jika tidak ditemukan buat default nya kosong
        $hour = $schedule['hours'][$hourId] ?? '';
        $seats = Ticket::whereHas('ticketPayment', function($q){
            $q->whereDate('paid_date', now()->format('Y-m-d'));
        })->whereTime('hour', $hour)->pluck('rows_of_seaats');
        $seatsFormat = array_merge(... $seats);
        // dd($seatsFormat);
        return view('schedule.show-seats', compact('schedule', 'hour', 'seatsFormat'));


    }

    public function index()
    {
        $ticketActive = Ticket::whereHas('ticketPayment', function($q){
            $q->whereDate('booked_date', now()->format('Y-m-d'))->where('paid_date', '<>', NULL);
        })->get();
        $ticketNonActive = Ticket::whereHas('ticketPayment', function($q){
            $q->whereDate('booked_date', '<',now()->format('Y-m-d'))->where('paid_date', '<>', NULL);
        })->get();
        return view('ticket.index', compact('ticketActive', 'ticketNonActive'));
    }

  public function chartData()
{
    $month = now()->month;

    $tickets = Ticket::whereHas('ticketPayment', function($q) use($month) {
        $q->whereMonth('booked_date', $month)
          ->whereNotNull('paid_date');
    })->get()->groupBy(function($ticket){
        return \Carbon\Carbon::parse($ticket['ticketPayment']['nooked_date'])->format('Y-m-d');
    })->toArray();
    // dd($tickets);

    

    $labels = array_keys($tickets);
    $data   = [];

    foreach($tickets as $ticket){
        array_push($data,count($ticket));
    }

    return response()->json([
        'labels' => $labels,
        'data' => $data,
    ]);
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'schedule_id' => 'required',
            // 'promo_id' => 'required',
            'rows_of_seaats' => 'required',
            'quantity' => 'required',
            'total_price' => 'required',
            'hour'=> 'required',

        ]);

        $createData = Ticket::create([
            'user_id' => $request->user_id,
            'schedule_id' => $request->schedule_id,
            'promo_id' => $request->promo_id,
            'rows_of_seaats' => $request->rows_of_seaats,
            'quantity' => $request->quantity,
            'total_price' => $request->total_price,
            'actived' => 1,
            'service_fee' => 4000 * $request->quantity,
            'hour' => $request->hour,
        ]);

        //hasil dikirimkan dalam bentuk respinse json karna nanti dari sini success nyq ditangani oleh $request->ajax()
        return response()->json([
            'message' => 'Berhasil membuat data tiket',
            'data' => $createData
        ]);
    }

    public function ticketOrder($ticketId){
       $ticket = Ticket::where('id', $ticketId)->with(['schedule.cinema', 'schedule.movie'])->first();

        $promos = Promo::where('actived', 1)->get();
        return view('schedule.order', compact('ticket', 'promos'));
    }

    public function createBarcode(request $request, $ticketId){
        // Format() : eksistensi file, size() : ukuran gambar, margin() : margin luar gambar
        $barcodeKode = 'TICKET' . $ticketId . rand(1,10);
        $qrImage = QrCode::format('svg')->size(300)->margin(2)->generate($barcodeKode);
        $fileName = $barcodeKode . '.svg';
        $path = 'barcodeCodes/' . $fileName;
        // Karena file bukan dari luar (generate), memindahkannya tidak bisa dengan storeAs gunakan storage::disk
        // Pindahkan gambar ke storage public
        Storage::disk('public')->put($path, $qrImage);

        $createData = TicketPayment::create([
            'ticket_id' => $ticketId,
            'rows_of_seaats' => $request->rows_of_seaats,
            'barcode' => $path,
            'status' => 'process',
            'booked_date' => now()
        ]);

        //Update total price jika menggunkan promo
        if($request->promo_id != NULL){
            $ticket = Ticket::find($ticketId);
            $promo = Promo::find($request->promo_id);
            if($promo &&  $promo['type'] == 'percent'){
                $totalPrice = $ticket['total_price'] - ($ticket['total_price'] * $promo['discount'] / 100);
            } else{
                $totalPrice = $ticket['total_price'] - $promo['discount'];
            }
            $ticket->update(['promo_id' => $request->promo_id, 'total_price' => $totalPrice]);
        }
        return response()->json(['message' => 'Berhasil membuat barcode pembayaran', 'data' => $createData]);
    }


    public function paymentPage($ticketId){
        $ticket = Ticket::where('id', $ticketId)->with(['promo', 'ticketPayment'])->first();
        return view('schedule.payment', compact('ticket'));
    }

    public function proofPayment($ticketId){
        $updateData = TicketPayment::where('ticket_id', $ticketId)->update([
            'paid_date' => now()
        ]);
        return redirect()->route('tickets.show' , $ticketId);
    }
    /**
     * Display the specified resourcex.
     */
    public function show(Ticket $ticket, $ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['schedule', 'schedule.cinema', 'schedule.movie', 'ticketPayment'])->first();
        return view('schedule.ticket-receipt', compact('ticket'));
    }

    public function exportPdf($ticketId){
        $tickets = Ticket::where('id', $ticketId)->with(['schedule', 'schedule.cinema', 'schedule.movie', 'ticketPayment'])->first()->toArray();
        view()->share('ticket', $tickets);
        $pdf = Pdf::loadView('schedule.pdf', $tickets);
        $fileName = "TICKET" . $tickets['id'] . '.pdf';
        return $pdf->download($fileName);
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ticket $ticket)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ticket $ticket)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */


    public function destroy(Ticket $ticket)
    {
        //
    }
}