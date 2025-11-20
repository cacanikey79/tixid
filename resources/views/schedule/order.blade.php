@extends('templates.app')

@section('content')
<div class="container my-5 p-4 card" style="margin-bottom: 10% !important">
    <div class="card-body">
        <h5 class="mb-5">RINGKASAN PEMESANAN</h5>

        <div class="d-flex">
            <img src="{{ asset('storage/' . $ticket['schedule']['movie']['poster']) }}" width="120">

            <div class="ms-4">
                <b class="text-warning">{{ $ticket['schedule']['cinema']['name'] }}</b>
                <b>{{ $ticket['schedule']['movie']['title'] }}</b>

                <table>
                    <tr>
                        <td>Genre</td>
                        <td style="width: 50px"></td>
                        <td><b>{{ $ticket['schedule']['movie']['genre'] }}</b></td>
                    </tr>
                    <tr>
                        <td>Sutradara</td>
                        <td></td>
                        <td><b>{{ $ticket['schedule']['movie']['director'] }}</b></td>
                    </tr>
                    <tr>
                        <td>Durasi</td>
                        <td></td>
                        <td><b>{{ $ticket['schedule']['movie']['duration'] }}</b></td>
                    </tr>
                    <tr>
                        <td>Rating Usia</td>
                        <td></td>
                        <td>
                            <b><span class="badge badge-danger">{{ $ticket['schedule']['movie']['age_rating'] }}</span></b>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <b class="text-secondary">NOMOR PESANAN: {{ $ticket['id'] }}</b>
        <hr>

        <b>Detail Pemesanan</b>
        <table>
            <tr>
                <td>Kursi Dipilih</td>
                <td style="width: 50px"></td>
                <td><b>{{ implode(',', $ticket['rows_of_seats']) }}</b></td>
            </tr>

            <tr>
                <td>Harga Tiket</td>
                <td></td>
                <td>
                    Rp. <b>{{ number_format($ticket['schedule']['price'], 0, ',', '.') }}</b>
                    <b class="text-secondary">x {{ $ticket['quantity'] }}</b>
                </td>
            </tr>

            <tr>
                <td>Biaya Layanan</td>
                <td></td>
                <td>Rp. 4.000 <b class="text-secondary">x {{ $ticket['quantity'] }}</b></td>
            </tr>
        </table>

        <p>Gunakan Promo :</p>
        <select name="promo_id" id="promo_id" class="form-select" onchange="selectPromo(this)">
            @if ($promos->count() < 1)
                <option disabled hidden selected>Tidak ada promo aktif saat ini</option>
            @else
                <option disabled hidden selected>Pilih Promo</option>
            @endif

            @foreach ($promos as $promo)
                <option value="{{ $promo['id'] }}">
                    {{ $promo['promo'] }} -
                    {{ $promo['tipe_promo'] == 'percent' ? $promo['diskon'] . '%' : 'Rp. ' . number_format($promo['discount'], 0, ',', '.') }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<input type="hidden" id="ticket_id" value="{{ $ticket['id'] }}">

<div class="fixed-bottom w-100 p-2 text-center"
     style="background: #112646; color: white; cursor: pointer"
     onclick="createQR()">
    <b>BAYAR SEKARANG</b>
</div>
@endsection

@push('script')
<script>
    let promoId = null;

    function selectPromo(element) {
        promoId = element.value;
    }

    function createQR() {
        let data = {
            _token: "{{ csrf_token() }}",
            promo_id: promoId,
            ticket_id: $("#ticket_id").val()
        };

        $.ajax({
            url: "{{ route('tickets.payment') }}",
            type: "POST",
            data: data,
            success: function(response) {
                const ticketId = response.data.ticket_id;
                window.location.href = `/tickets/${ticketId}/payment`;
            },
            error: function(xhr) {
                alert("Terjadi kesalahan saat mengirim data");
                console.error(xhr.responseText);
            }
        });
    }
</script>
@endpush
