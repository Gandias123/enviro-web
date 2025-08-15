<!-- Modal Detail Pemesanan -->
<div class="modal fade" id="modalBookingNotificaton" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Detail Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12">
                        {!! Form::hidden('booking_id', null) !!}

                        <div class="form-group row">
                            <label class="col-lg-3 col-form-label">No Invoice:</label>
                            <div class="col-lg-6">
                                <input type="text" class="form-control form-control-sm" id="detail-inv-no" readonly />
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-3 col-form-label">Waktu Pemesanan:</label>
                            <div class="col-lg-6">
                                <input type="text" class="form-control  form-control-sm" id="detail-booking-date"
                                    readonly />
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-3 col-form-label">Nama Pemesan:</label>
                            <div class="col-lg-6">
                                <input type="text" class="form-control  form-control-sm" id="detail-customer-name"
                                    readonly />
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-3 col-form-label">No Telp:</label>
                            <div class="col-lg-6">
                                <div class="input-group">
                                    <input type="text" class="form-control form-control-sm" id="detail-customer-phone"
                                        readonly>
                                    <div class="input-group-append">
                                        <button class="btn btn-secondary btn-sm" type="button" id="btn-to-whatsapp"><i
                                                class="fab fa-whatsapp"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <h4>Info Venue</h4>
                        <hr>

                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Venue</th>
                                    <th>Hari dan Tanggal</th>
                                    <th>Jam</th>
                                    <th>Total Jam</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td id="detail-venue-name"></td>
                                    <td id="detail-venue-date"></td>
                                    <td id="detail-venue-time"></td>
                                    <td id="detail-venue-total-time"></td>
                                    <td id="detail-venue-total-venue"></td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="row">
                            <div class="col-9">
                                <h4>Info Pembayaran</h4>
                                <hr>

                                <div class="form-group row">
                                    <label class="col-lg-3 col-form-label">Total Tagihan:</label>
                                    <div class="col-lg-9">
                                        <input type="text" class="form-control form-control-sm" id="detail-total-price"
                                            readonly />
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-3 col-form-label">Total Pembayaran:</label>
                                    <div class="col-lg-9">
                                        <input type="text" class="form-control form-control-sm" id="detail-total-bill"
                                            readonly />
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-3 col-form-label">Status Pembayaran:</label>
                                    <div class="col-lg-9">
                                        {!! Form::select('validatePayment', [], null, [
                                        'class' => 'form-control form-control-sm',
                                        'id' => 'validate-payment',
                                        ]) !!}
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-3 col-form-label">Status Pemesanan:</label>
                                    <div class="col-lg-9">
                                        {!! Form::select('validateBook', [], null, [
                                        'class' => 'form-control form-control-sm',
                                        'id' => 'validate-book',
                                        ]) !!}
                                    </div>
                                </div>
                                {{-- <div class="form-group col-md-9">
                                <label>Alasan:</label>
                                {!! Form::text('reason', null, ['class' => 'form-control form-control-sm', 'disabled' => '']) !!}
                            </div>        --}}
                            </div>
                            <div class="col-3">
                                <h4>Bukti Pembayaran</h4>
                                <hr>
                                <div class="row">
                                    <div class="form-group">
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/6/65/No-Image-Placeholder.svg"
                                            class="img-fluid" id="detail-proof-payme">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-danger font-weight-bold"
                    data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-info font-weight-bold" id="btn-download-invoice">Unduh
                    Invoice</button>
                <button type="button" class="btn btn-success font-weight-bold" id="btn-process-booking">Simpan</button>
            </div>
        </div>
    </div>
</div>
<!-- End Modal Detail Pemesanan -->

<!-- Fungsi untuk menampilkan data pada modal -->
<script>
    $('#modalBookingNotificaton').on('show.bs.modal', function(e) {
        var button = $(e.relatedTarget);
        var modal = $(this);
        console.log(button.data);
        console.log(modal);

        $("#btn-download-invoice").prop('disabled', true);

        $.get(button.data("url"), function(data, status) {
            if (status == "success") {
                modal.find("input[name='booking_id']").val(data.booking.id);
                modal.find("#detail-inv-no").val(data.booking.inv_no);
                modal.find("#detail-customer-name").val(data.booking.first_name + " " +
                    data.booking.last_name);
                modal.find("#detail-customer-phone").val(data.booking.phone);
                modal.find("#detail-booking-date").val(data.booking.booking_date);
                modal.find("#detail-total-price").val('Rp ' + parseInt(data.booking
                        .total_price)
                    .toLocaleString('id-ID'));
                modal.find("#detail-total-bill").val('Rp ' + parseInt(data.booking
                        .total_bill)
                    .toLocaleString('id-ID'));
                modal.find("#detail-total-paid").val(data.booking.total_paid != null ?
                    'Rp ' + parseInt(data.booking.total_paid).toLocaleString('id-ID') :
                    '-');
                modal.find("#detail-venue-name").text(data.booking_detail.sc_name + '(' +
                    data.booking_detail.sc_code +
                    ') - ' + data.booking_detail.venue_name + ' (' + data.booking_detail
                    .venue_code + ')');
                modal.find("#detail-venue-type").text(data.booking_detail.type);
                modal.find("#detail-venue-date").text(data.booking_detail
                    .booking_detail_date);
                modal.find("#detail-venue-time").text(data.booking_detail.time_begin +
                    " - " + data
                    .booking_detail.time_end);
                modal.find("#validate-book").val(data.booking.booking_status_id);
                modal.find("#validate-payment").val(data.booking.payment_status_id);
                modal.find("#detail-proof-payme").val(data.booking.proof_of_payment);
                $("#btn-download-invoice").prop('disabled', false);

                // Mengubah nilai atribut src gambar
                var newImageUrl = "{{ asset('/media/') }}" + "/" + data.booking.proof_of_payment;
                $("#detail-proof-payme").attr('src', newImageUrl);

                // menambahkan nilai ke select payment status
                $('#validate-payment').empty();
                $.each(data.payment_status, function(key, value) {
                    var option = $('<option>', {
                        value: key,
                        text: value,
                        class: 'form-select form-select-sm form-select-solid'
                    });

                    if (data.booking.payment_status_id == key) {
                        option.attr('selected', 'selected');
                    }

                    $('#validate-payment').append(option);
                })
                
                // menambahkan nilai ke select booking status
                $('#validate-book').empty();
                $.each(data.booking_status, function(key, value) {
                    var option = $('<option>', {
                        value: key,
                        text: value,
                        class: 'form-select form-select-sm form-select-solid'
                    });

                    if (data.booking.booking_status_id == key) {
                        option.attr('selected', 'selected');
                    }

                    $('#validate-book').append(option);
                })
                
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Ada kesalahan!',
                });

                $("#btn-download-invoice").prop('disabled', true);
            }
        });
    });

    $("input[name='validateBook']").change(function() {
                if ($(this).val() == '1') {
                    $('input[name="reason"]').prop('disabled', true);
                } else {
                    $('input[name="reason"]').prop('disabled', false);
                }
            });

    $("#btn-to-whatsapp").click(function() {
        var phone = $("#detail-customer-phone").val();
        var check = phone.slice(0, 2);

        if (check == '08' || check == '62') {
            phone = phone.replace(/^0|^62/, '62');
        }

        var url = "https://api.whatsapp.com/send?phone=" + phone;

        window.open(url, '_blank');
    })

    $("#btn-process-booking").click(function() {
        var bookingId = $("input[name='booking_id']").val();
        var validateBook = $("#validate-book").val();
        var validatePayment = $("#validate-payment").val();
        var reason = $("input[name='reason']").val();

        if (validateBook == '') {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Status booking harus dipilih!',
            });
            return false;
        }

        if (validatePayment == '') {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Status pembayaran harus dipilih!',
            });
            return false;
        }

        Swal.fire({
            title: "Apa Anda Yakin?",
            text: "Melakukan perubahan pada booking ini!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#5cb85c",
            confirmButtonText: "Ya",
            cancelButtonText: "Tidak ",
        }).then(function(data) {
            if (data.isConfirmed) {
                $.ajax({
                    url: "{{ route('bookings.validate') }}",
                    method: 'POST',
                    data: {
                        '_token': '{{ csrf_token() }}',
                        'booking_id': bookingId,
                        'validate_book': validateBook,
                        'validate_payment': validatePayment,
                        'reason': reason
                    },
                    success: function(result) {
                        if (result.status == true) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: 'Booking berhasil disimpan.',
                            });

                            window.location.reload();

                            $('#modalBooking').modal('hide');
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: result.message ??
                                    'Ada kesalahan!',
                            });
                        }
                    },
                    error: function(request, msg, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Ada kesalahan!',
                        });
                    }
                });

            };
        });
    });
</script>
<!-- End Fungsi untuk menampilkan data pada modal -->


<!-- Fungsi untuk menampilkan list notifikasi -->
<script>
    $(document).ready(function () {
        menu = [
            {
                "menu" : "booking",
                "sub_menu" : null,
                "sub_menu_category" : null,
                "sub_menu_category_status" : null,
                "menu_text" : "List Booking",
            },
        ];
        getDataNotification(menu);
    });

    // ambil data notifikasi untuk header
    function getDataNotification(menu = []) {
        $.ajax({
            url: "{{ route('notification.getData') }}",
            method: 'GET',
            data: {
                menu: menu
            },
            contentType: 'application/json',
            success: function(result) {
                // load header tab notification
                console.log(result);
                $.each(result.data.header, function(index, value) {
                    console.log(value);
                    if (value.menu_text == 'List Booking') {
                        value.menu_text = "Pemesanan";
                    }

                    if (value.count_total > 0) {
                        var is_active = '';
                        var is_show = '';
                        if (index == 0) {
                            $(".notification-header-tap").removeClass("active");
                            $(".notification-header-tap").removeClass("show");
                            is_active = 'active';
                            is_show = 'show';
                        }

                        // load pilihan tab view notification
                        var html_tab = `
                            <li class="nav-item notification-header-tap-` + value.menu_id + `">
                                <a class="nav-link text-white opacity-75 opacity-state-100 pb-4 notification-header-tap ` + is_active + `" data-bs-toggle="tab" href="#kt_topbar_notifications_` + value.menu_id + `" data-count_total="` + value.count_total + `">` + value.menu_text + `</a>
                            </li>
                        `;
                        if ($(".nav-item.notification-header-tap-" + value.menu_id).length == 0) {
                            $("#kt_topbar_notifications_nav").append(html_tab);
                        } else {
                            $(".nav-item.notification-header-tap-" + value.menu_id).replaceWith(html_tab);
                        }
    
                        // content detail
                        var html_content_detail = ``;
                        $.each(value.data, function(index_detail, value_detail) {
                            html_content_detail += `
                                <div class="scroll-y mh-325px my-5 px-8">
                                    <div class="d-flex flex-stack py-1">
                                        <div class="d-flex align-items-center me-2">
                                            <span style="min-width: 80px !important;" class="badge badge-light me-4">` + value_detail.notification_date + `</span>
                                            <a href="#" data-url="` + value_detail.notification_url + `" class="text-gray-800 text-hover-primary fw-bold" data-bs-toggle="modal" data-bs-target="#modalBookingNotificaton">` + value_detail.first_name + `</a>
                                        </div>
                                        <span class="badge badge-light-success fs-8">` + value_detail.notification_type + `</span>
                                    </div>
                                </div>
                            `;
                        });
    
                        // content utama
                        var html_content = `
                            <div class="tab-pane fade notification-header-tap ` + is_show + ` ` + is_active + ` notification-header-tap-` + value.menu_id + `" id="kt_topbar_notifications_` + value.menu_id + `" role="tabpanel">
                                ` + html_content_detail + `
    
                                <div class="py-3 text-center border-top">
                                    <a href="` + value.data_first.url_show_all + `" class="btn btn-color-gray-600 btn-active-color-primary">
                                        Lihat Semua
                                        {!! theme()->getSvgIcon("icons/duotune/arrows/arr064.svg", "svg-icon-5") !!}
                                    </a>
                                </div>
                            </div>
                        `;
                        if ($(".tab-pane.notification-header-tap-" + value.menu_id).length == 0) {
                            $("#kt_topbar_notifications_content").append(html_content);
                        } else {
                            $(".tab-pane.notification-header-tap-" + value.menu_id).replaceWith(html_content);
                        }
                    } else {
                        $(".notification-header-tap-" + value.menu_id).remove();
                    }
                });
            },
            error: function(request, msg, error) {
                // handle failure
            }
        });
    }
</script>