<x-base-layout>
    <div class="card">

        <div class="card-body">
            <div class="row">
                 @include('permissions.show_fields')
            </div>
        </div>

          <div class="card-footer d-flex justify-content-start pt-7">
                <a class="btn btn-sm btn-light fw-bolder btn-active-light-primary me-2 " href="{{ route('permissions.index')  }}">
                    Kembali
                </a>
              
            </div>
    </div>
</x-base-layout>
