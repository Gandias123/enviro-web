@@extends('layouts.app')

@@section('content')
    <div class="card">

        <div class="card-body">
            <div class="row">
                 @@include('{{ $config->prefixes->getViewPrefixForInclude() }}{{ $config->modelNames->snakePlural }}.show_fields')
            </div>
        </div>

          <div class="card-footer d-flex justify-content-start pt-7">
                <a class="btn btn-sm btn-light fw-bolder btn-active-light-primary me-2 " href="@{{ route('{!! $config->prefixes->getRoutePrefixWith('.') !!}{!! $config->modelNames->camelPlural !!}.index') }}">
                    Kembali
                </a>
              
            </div>
    </div>
@@endsection
