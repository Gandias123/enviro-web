<x-base-layout>
    <div class="card">
        <!--begin::Card header-->
        <div class="card-header border-0 pt-6">             
            <!--begin::Card title-->
            <div class="card-title">
                <!--begin::Search-->
                <div class="d-flex align-items-center position-relative my-1">
                    {!! theme()->getSvgIcon("icons/duotune/general/gen021.svg",'svg-icon-1 position-absolute ms-6') !!}
                    <input class="form-control form-control-sm form-control-solid w-300px ps-15" data-kt-datatablebuilder-filter="search" placeholder="Cari Data" type="text"/>
                </div>
                <!--end::Search-->
            </div>
            <!--begin::Card title-->
            <!--begin::Card toolbar-->
            <div class="card-toolbar">
                <!--begin::Toolbar-->
                <div class="d-flex justify-content-end" data-kt-customer-table-toolbar="base">
                    <!--begin::Add customer-->
                    <a class="btn btn-sm btn-primary mx-3" href="{{ url('export-customer') }}" href="#">
                        <i class="fa fa-upload">
                        </i>
                        Export
                    </a>
                    <a class="btn btn-sm btn-primary" href="{{ route('users.create') }}" type="button">
                        <i class="fa fa-plus">
                        </i>
                        Tambah Data
                    </a>
                    <!--end::Add customer-->
                </div>
                <!--end::Toolbar-->
            </div>
            <!--end::Card toolbar-->
        </div>
        <div class="card-body pt-6">
            @include('flash::message')
            <div class="clearfix">
            </div>
            @include('users.table')
        </div>
    </div>
</x-base-layout>
