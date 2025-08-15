@@extends('layouts.app')

@@section('content')
        @@include('adminlte-templates::common.errors')
        <div class="card">
             <div class="card-header pt-7" id="kt_chat_contacts_header"> 
                <div class="card-title">
                    <h2>
                        Edit {{ $config->modelNames->humanPlural }}
                    </h2>
                </div>
                <!--end::Card title-->
            </div>

            @{!! Form::model(${{ $config->modelNames->camel }}, ['route' => ['{{ $config->prefixes->getRoutePrefixWith('.') }}{{ $config->modelNames->camelPlural }}.update', ${{ $config->modelNames->camel }}->{{ $config->primaryName }}], 'method' => 'patch']) !!}

            <div class="card-body">
                <div class="row">
                    @@include('{{ $config->prefixes->getViewPrefixForInclude() }}{{ $config->modelNames->snakePlural }}.fields')
                </div>
            </div>

             <div class="card-footer d-flex justify-content-end pt-7">
                <a class="btn btn-sm btn-light fw-bolder btn-active-light-primary me-2 " href="@{{ route('{!! $config->prefixes->getRoutePrefixWith('.') !!}{!! $config->modelNames->camelPlural !!}.index') }}">
                    Kembali
                </a>
                @{!! Form::submit('Simpan', ['class' => 'btn btn-sm mx-2 fw-bolder btn-primary']) !!}
            </div>

            @{!! Form::close() !!}

        </div>
 
@@endsection
