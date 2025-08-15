<script>
    $(document).ready(function() {
            initDatatable();
        });
</script>

<script>
    function initDatatable() {
        var table = $('.yajra-datatable').DataTable({
            processing: true,
            serverSide: true,
            autoWidth: false,
            ajax : {
                "url": "{{ url('admin/init-datatable-role') }}",
                "type": "GET",
                "data": {
                }
            },
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center', searchable: false, orderable: false},
                {data: 'name', name: 'name'},
                {data: 'role_permission', name: 'role_permission'},
                {
                    data: 'action',
                    name: 'action',
                    className: 'text-center',
                    orderable: false,
                    searchable: false,
                },
            ],
        });
    }
</script>
