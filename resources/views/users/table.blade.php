{!! $dataTable->table(['class'=>'table table-striped table-bordered gy-2 gs-2']) !!}

@section('scripts')
    {{ $dataTable->scripts() }}
<script type="text/javascript">
    @php
        $tableId = $dataTable->getTableAttribute('id');
    @endphp
    document.querySelector('[data-kt-{{$tableId}}-filter="search"]').addEventListener("keyup", function (t) {
        if (t.keyCode === 13) {
        window.LaravelDataTables["{{$tableId}}"].search(t.target.value).draw();
       }
    });

     $('#{{ $tableId }}').on('click', '.btn-delete[data-remote]', function(e) {
    e.preventDefault();

    var url = $(this).data('remote');
    var trclose = $(this).closest("tr");

     trclose.addClass('table-danger');

     Swal.fire({
            title: "Apa Anda Yakin?",
            text: "Menghapus data ini!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Hapus !",
            cancelButtonText: "Tidak ",
          }).then(function (data) {
            if (data.isConfirmed) {

                trclose.fadeOut(1000,
                    function() {
                        trclose.remove();
                    });

                 $.ajax({
                url: url,
                method: 'DELETE',
                data : { '_method':'delete' },
                contentType: 'application/json',
                headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                success: function(result) {

                      Swal.fire('Informasi',
                            'data berhasil dihapus.',
                            'success');
                },
                error: function(request,msg,error) {
                    // handle failure
                }
            });

    };
             trclose.removeClass('table-danger');

        });

});
</script>
@endsection
