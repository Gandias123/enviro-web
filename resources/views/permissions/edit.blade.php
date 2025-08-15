<x-base-layout>
        @include('adminlte-templates::common.errors')
        <div class="card">
             <div class="card-header pt-7" id="kt_chat_contacts_header"> 
                <div class="card-title">
                    <h2>
                        Edit Permissions
                    </h2>
                </div>
                <!--end::Card title-->
            </div>

            {!! Form::model($permissions, ['route' => ['permissions.update', $permissions->id], 'method' => 'patch']) !!}

            <div class="card-body">
                <div class="row">
                    @include('permissions.fields')
                </div>
            </div>

             <div class="card-footer d-flex justify-content-end pt-7">
                <a class="btn btn-sm btn-light fw-bolder btn-active-light-primary me-2 " href="{{ route('permissions.index') }}">
                    Kembali
                </a>
                {!! Form::submit('Simpan', ['class' => 'btn btn-sm mx-2 fw-bolder btn-primary']) !!}
            </div>

            {!! Form::close() !!}

        </div>
 
</x-base-layout>
