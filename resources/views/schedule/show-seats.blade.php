@extends('templates.app')

@section('content')
    <div class="container card my-5 p-4" style="margin-buttom: 10% !important">
        <div class="card-body">
            <div>
                <b>{{ $schedule['cinema']['name'] }}</b>
                <br>
                {{-- now() : ambil taggal hari ini, format d untuk tanggal, f untuk nama bulan, dan y untuk tahun --}}
                <b>{{ now()->format('d F, Y') }} || {{ $schedule['hours'][0] }}</b>
            </div>

            <div class="alert my-3 alert-secondary">
                <i class="fs-selse fs-info text-danger me-3"></i>Anak berusia 2 tahun keatas wajib membeli tiket.
            </div>
            <div class="d-flex justify-content-center">
                <div class="row w-75">
                    <div class="col-4 d-flex">
                        <div style="width: 20px; height: 20px; background: #112646"></div>Kursi Tersedia
                    </div>
                    <div class="col-4 d-flex">
                        <div style="width: 20px; height: 20px; background: #eaeaea"></div>Kursi Terjual
                    </div>
                    <div class="col-4 d-flex">
                        <div style="width: 20px; height: 20px; background: blue"></div>Kursi Dipilih
                    </div>
                </div>
            </div>
            @php
                $row = range('A', 'H');
                $col = range(1, 18);
            @endphp
            @foreach ($row as $baris)
                <div class="d-flex justify-content-center">
                    @foreach ($col as $nomorKursi)
                        @if ($nomorKursi == 7)
                            <div style="width: 55px"></div>
                        @endif
                        @php
                            $seats = $baris . '-' . $nomorKursi;
                        @endphp

                        @if (in_array($seats, $seatsFormat))
                            <div
                                style="background: #eaeaea; color: black; text-align: center; padding-top: 10px; width: 45px; height: 45px; border-radius: 10px;
                        margin: 10px 3px; cursor: pointer">
                                {{ $baris }}-{{ $nomorKursi }}
                            </div>
                        @else
                            <div style="background: #112646; color: white; text-align: center; padding-top: 10px; width: 45px; height: 45px; border-radius: 10px;
                        margin: 10px 3px; cursor: pointer"
                                onclick="selectedSeats('{{ $schedule->price }}', '{{ $baris }}', '{{ $nomorKursi }}', this)">
                                {{ $baris }}-{{ $nomorKursi }}
                            </div>
                        @endif
                    @endforeach
                </div>
            @endforeach
        </div>
        <div class="fixed-buttom w-100 bg-light text-center p-4">
            <b class="text-center">LAYAR BIOSKOP</b>
            <div class="row mt-4" style="border: 1px solid #eaeaea">
                <div class="col-6 p-4 text-center" style="border: 1px solid #eaeaea">
                    <h5>Total Harga</h5>
                    <h5 id="totalPrice">Rp. -</h5>
                </div>
                <div class="col-6 p-4 text-center" style="border: 1px solid #eaeaea">
                    <h5>Tempat Duduk</h5>
                    <h5 id="seats">belum dipilih</h5>
                </div>
            </div>
            <input type="hidden" name="user_id" id="user_id" value="{{ Auth::user()->id }}">
            <input type="hidden" name="schedule_id" id="schedule_id" value="{{ $schedule->id }}">
            <input type="hidden" name="hours" id="hours" value="{{ $hour }}">
            <div class="text-center p-2 w-100" style="cursor: pointer" id="btnOrder"><b>RINGKASAN ORDER</b></div>
        </div>
    @endsection

    @push('script')
        <script>
            //menyimpan data kursi yang di pilih
            let seats = [];
            let total_price = 0;

            function selectedSeats(price, baris, nomorKursi, element) {
                // buat A-1
                let seat = baris + "-" + nomorKursi;
                //cek apakah kursi ini sudah di pilih sebelumnya, cek dari apakah ada di array seats di atas atau engga jika ada kembalikan index nya
                let indexSeat = seats.indexOf(seat);
                //jika tidak ada berarti kursi baru di pilih. kalau ga ada index nya -1
                if (indexSeat == -1) {
                    //kalau gaada kasih warna biru terang dan di simpan data kursi ke array di atas
                    element.style.background = "blue";
                    seats.push(seat);
                } else {
                    //jika ada, berarti ini klik kedua kali di kursi tsb. kembalikan warna ke biru tua dan hapus item dari aarray
                    element.style.background = "#112646";
                    seats.splice(indexSeat, 1);
                }

                let totalPriceElement = document.querySelector("#totalPrice");
                let seatsElement = document.querySelector("#seats");
                totalPrice = price * (seats.length);
                totalPriceElement.innerText = "Rp. " + totalPrice;
                seatsElement.innerText = seats.join(", ");
                let btnOrder = document.querySelector("#btnOrder");
                if (seats.length >= 1) {
                    btnOrder.style.background = '#112646'
                    btnOrder.style.color = 'white';
                    btnOrder.onclick = createTicket;
                } else {
                    btnOrder.style.background = '';
                    btnOrder.style.color = '';
                }
            }

            function createTicket() {
                // AJAX (asynchronus javascript and XML untuk menmabahlan data di js ke database dan hanya bisa digunakan mel;alui jQuery (library))
                $.ajax({
                    url: "{{ route('tickets.store') }}",
                    method: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        user_id: $("#user_id").val(),
                        schedule_id: $("#schedule_id").val(),
                        hours: $("#hours").val(),
                        quantity: seats.length,
                        total_price: totalPrice,
                        rows_of_seats: seats,
                    },
                    success: function(response) {
                        // console.log(response)
                        let ticketId = response.data.id;
                        window.location.href = `/tickets/${ticketId}/order`;
                    },
                    error: function(message) {
                        alert(" Terjadi kesalahan ketika membuat data tiket !");
                    }
                })
            }
        </script>
    @endpush
