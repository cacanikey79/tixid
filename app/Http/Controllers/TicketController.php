<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketPayment;
use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\Promo;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class TicketController extends Controller
{
    public function showSeats($scheduleId, $hourId)
    {
        $schedule = Schedule::where('id', $scheduleId)->with('cinema')->first();
        $hour = $schedule['hours'][$hourId] ?? '-';
        $seats = Ticket::whereHas('ticketPayment', function ($q) {
            $q->whereDate('paid_date', now()->format('Y-m-d'));
        })->whereTime('hours', $hour)->pluck('rows_of_seats');

        $seatsFormat = array_merge(...$seats);
        // dd($seatsFormat);
        return view('schedule.show-seats', compact('schedule', 'hour', 'seatsFormat'));
    }
    public function chartData()
    {
        // ambil dara dibulan ini
        $month = now()->format('m'); // dibulan saat ini
        // ambil data tikt yg sudah dibayar dan dibayar di bulan ini, kemudian kelompokkan datanya berdasarkan tanggal pembayaran (groupBy)
        $tickets = Ticket::whereHas('ticketPayment', function ($q) use ($month) {
            // whereMonth : mencari berdasarkan bulan
            $q->whereMonth('paid_date', $month);
        })->get()->groupBy(function ($ticket) {
            return \Carbon\Carbon::parse($ticket->ticketPayment->paid_date)->format('Y-m-d');
        })->toArray();
        // tickets berisi ["tanggal" => datadigitaltersebut]
        // pisahkan tanggal untuk laberls di chartjs
        $labels = array_keys($tickets);
        // hitung isi data di key tanggal tersebut, untuk data di chartjs
        $data = [];
        foreach ($tickets as $item) {
            // simpan hasil count() ke array data
            array_push($data, count($item));
        }
        return response()->json([
            'labels' => $labels,
            'data' => $data,
        ]);
    }
    public function index()
    {
        $ticketActive = Ticket::wherehas('ticketPayment', function ($q) {
            $q->whereDate('booked_date', now()->format('Y-m-d'))->where(
                'paid_date',
                '<>',
                NULL
            );
        })->get();
        // <> tidak sama dengan
        $ticketNonActive = Ticket::wherehas('ticketPayment', function ($q) {
            $q->whereDate('booked_date', '<', now()->format('Y-m-d'))->where
            ('paid_date', '<>', NULL);
        })->get();
        return view('ticket.index', compact('ticketActive', 'ticketNonActive'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'schedule_id' => 'required',
            'hours' => 'required',
            'total_price' => 'required',
            'quantity' => 'required',
            'rows_of_seats' => 'required',
        ]);

        $createData = Ticket::create([
            'user_id' => $request->user_id,
            'schedule_id' => $request->schedule_id,
            'hours' => $request->hours,
            'total_price' => $request->total_price,
            'quantity' => $request->quantity,
            'rows_of_seats' => $request->rows_of_seats,
            'actived' => 0,
            'date' => now()
        ]);

        return response()->json([
            'message' => 'Berhasil membuat data tiket',
            'data' => $createData
        ]);
    }

    public function ticketOrder($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)
            ->with('schedule.movie', 'schedule.cinema')
            ->first();

        $promos = Promo::where('active', 1)->get();

        return view('schedule.order', compact('ticket', 'promos'));
    }

    public function ticketPayment(Request $request)
    {
        $kodeBarcode = 'TICKET' . $request->ticket_id;

        $qrImage = QrCode::format('svg')
            ->size(300)
            ->margin(2)
            ->errorCorrection('H')
            ->generate($kodeBarcode);

        $filename = $kodeBarcode . '.svg';
        $path = 'barcodes/' . $filename;
        Storage::disk('public')->put($path, $qrImage);

        $createData = TicketPayment::create([
            'ticket_id' => $request->ticket_id,   // ⬅ WAJIB!
            'barcode' => $path,
            'status' => 'process',
            'booked_date' => now()
        ]);

        $ticket = Ticket::find($request->ticket_id);

        if ($request->promo_id != null) {
            $promo = Promo::find($request->promo_id);

            if ($promo['type'] == 'percent') {
                $discount = $ticket['total_price'] * ($promo['discount'] / 100);
            } else {
                $discount = $promo['discount'];
            }

            $totalPrice = $ticket['total_price'] - $discount;

            Ticket::where('id', $request->ticket_id)->update([
                'promo_id' => $request->promo_id,
                'total_price' => $totalPrice
            ]);
        }

        return response()->json([
            'message' => 'Berhasil membuat pesanan tiket sementara!',
            'data' => [
                'ticket_id' => $request->ticket_id,   // ⬅ WAJIB!
                'payment' => $createData
            ]
        ]);
    }

    public function ticketPaymentPage($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with((['promo', 'ticketPayment', 'schedule']))->first();
        return view('schedule.payment', compact('ticket'));
    }

    public function paymentProof($ticketId)
    {
        $updateData = Ticket::where('id', $ticketId)->update([
            'actived' => 1,
        ]);
        $updatePayment = TicketPayment::where('ticket_id', $ticketId)->update([
            'paid_date' => now()
        ]);
        return redirect()->route('tickets.receipt', $ticketId);
    }
    public function ticketReceipt($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['schedule', 'schedule.cinema', 'schedule.movie', 'ticketPayment'])->first();
        return view('schedule.receipt', compact('ticket'));
    }
    public function exportPdf($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['schedule', 'schedule.cinema', 'schedule.movie', 'promo', 'ticketPayment'])->first()->toArray();
        view()->share('ticket', $ticket);

        $pdf = Pdf::loadView('schedule.export-pdf', $ticket);
        $fileName = 'TICKET' . $ticket['id'] . '.pdf';
        return $pdf->download($fileName);
    }
    public function show(Ticket $ticket)
    {
        //
    }

    public function edit(Ticket $ticket)
    {
        //
    }

    public function update(Request $request, Ticket $ticket)
    {
        //
    }

    public function destroy(Ticket $ticket)
    {
        //
    }
}
