<!-- Name Field -->
<div class="form-group row mb-4">
    <div class="col-sm-6">
        {!! Form::label('name', 'Name:', ['class' => 'fw-bold form-label form-label-sm']) !!}
        {!! Form::text('name', null, ['class' => 'form-control form-control-sm  form-control-solid']) !!}
    </div>
</div>

<!-- Guard Name Field -->
<div class="dataTables_wrapper dt-bootstrap4 no-footer">
    <div class="table-responsive">
        <div class="dataTables_scroll">
            <table class="table table-striped table-bordered gy-2 gs-2" border="1px">
                <thead>
                    <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                        <th class="min-w-200px text-center">Nama</th>
                        <th class="min-w-50px text-center">Beri Akses</th>
                    </tr>
                </thead>
                <tbody>
                <tbody id="list_permissions">
                    @php
                        $i = 1;
                    @endphp

                    @if (isset($permissions))
                        @foreach ($permissions as $item)
                            <tr id="permissions{{ $i }}">
                                <td>
                                    {{ $item['name'] }}
                                </td>
                                <td style="text-align: center;">
                                    <input id="permission_id{{ $i }}" name="permission_id[]" type="checkbox"
                                        value="{{ $item['id'] }}"
                                        @php
if (isset($permissions_checked)) {
                                                    foreach ($permissions_checked as $key_checked => $item_checked) {
                                                        if ($item->id == $item_checked->id) {
                                                            echo "checked";
                                                        }
                                                    }
                                                } @endphp
                                        class="checkboxes" />
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>
