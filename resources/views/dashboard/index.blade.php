<x-base-layout>
    @if (auth()->user()->hasRole('superadmin') == false)
        <!--begin::Row-->
        <div class="row gy-5 g-xl-8">
            <!--end::Col-->
            <!--begin::Col-->
            <div class="col-12">
                <!--begin::Table widget 14-->
                <div class="card card-flush h-md-100">
                    <!--begin::Header-->
                    <div class="card-header pt-7">
                        <!--begin::Title-->
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label fw-bold text-gray-800">Transaksi Hari Ini</span>
                        </h3>
                        <!--end::Title-->
                    </div>
                    <!--end::Header-->
                    <!--begin::Body-->
                    <div class="card-body pt-6">
                        <!--begin::Table container-->
                        <div class="table-responsive">
                            <!--begin::Table-->
                            <table class="table table-row-dashed align-middle gs-0 gy-3 my-0">
                                <!--begin::Table head-->
                                <thead>
                                    <tr class="fs-7 fw-bold text-gray-400 border-bottom-0">
                                        <th class="p-0 pb-3 min-w-100px text-start">INVOICE</th>
                                        <th class="p-0 pb-3 min-w-130px text-end">TOTAL TAGIHAN</th>
                                        <th class="p-0 pb-3 min-w-130px text-end">TOTAL BAYAR</th>
                                        <th class="p-0 pb-3 min-w-155px text-end pe-12">STATUS</th>
                                    </tr>
                                </thead>
                                <!--end::Table head-->
                                <!--begin::Table body-->
                                <tbody>
                                    @foreach ($today_trans as $item)
                                        <tr>
                                            <td><span class="text-gray-600 fw-bold fs-6">{{ $item['inv_no'] }}</span>
                                            </td>
                                            <td class="text-end pe-0">
                                                <span
                                                    class="text-gray-600 fw-bold fs-6">{{ \CustomHelp::idr($item['total_bill']) }}</span>
                                            </td>
                                            <td class="text-end pe-0">
                                                <span
                                                    class="text-gray-600 fw-bold fs-6">{{ \CustomHelp::idr($item['total_paid']) }}</span>
                                            </td>
                                            <td class="text-end pe-12">
                                                <span
                                                    class="badge py-3 px-4 fs-7 badge-light-primary">{{ $item['booking_status'] }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <!--end::Table body-->
                            </table>
                        </div>
                        <!--end::Table-->
                    </div>
                    <!--end: Card Body-->
                </div>
                <!--end::Table widget 14-->
            </div>
            <!--end::Col-->
        </div>
        <!--end::Row-->
    @else
        <!--begin::Row-->
        <div class="row gy-5 g-xl-8">
            <div class="col-4">
                <div class="card card-flush"
                    style="background: linear-gradient(210deg, #CE2C02, #F25A2B) !important;background-image:url('/metronic8/demo1/assets/media/patterns/vector-1.png')">
                    <!--begin::Header-->
                    <div class="card-header pt-5">
                        <!--begin::Title-->
                        <div class="card-title d-flex flex-column">
                            <!--begin::Amount-->
                            <span class="fs-2hx fw-bold text-white me-2 lh-1 ls-n2">0</span>
                            <!--end::Amount-->

                            <!--begin::Subtitle-->
                            <span class="text-white opacity-75 pt-1 fw-semibold fs-6">Customer</span>
                            <!--end::Subtitle-->
                        </div>
                        <!--end::Title-->
                    </div>
                    <!--end::Header-->

                    <!--begin::Card body-->
                    <div class="card-body d-flex align-items-end pt-0">
                        <!--begin::Progress-->
                        <div class="d-flex align-items-center flex-column mt-3 w-100">
                            <div
                                class="d-flex justify-content-between fw-bold fs-6 text-white opacity-75 w-100 mt-auto mb-2">
                                <span>0 Aktif</span>
                                <span>0 Nonaktif</span>
                            </div>
                        </div>
                        <!--end::Progress-->
                    </div>
                    <!--end::Card body-->
                </div>
            </div>
            <!--end::Card widget 20-->

            <!--begin::Col-->
            <div class="col-xl-8 mb-5 mb-xl-10">

                <!--begin::Table widget 9-->
                <div class="card card-flush h-xl-100">
                    <!--begin::Header-->
                    <div class="card-header pt-5">
                        <!--begin::Title-->
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label fw-bold text-gray-800">Jasa terlaris</span>
                        </h3>
                        <!--end::Title-->
                    </div>
                    <!--end::Header-->

                    <!--begin::Body-->
                    <div class="card-body py-3">
                        <!--begin::Table container-->
                        <div class="table-responsive">
                            <!--begin::Table-->
                            <table class="table table-row-dashed align-middle gs-0 gy-4">
                                <!--begin::Table head-->
                                <thead>
                                    <tr class="fs-7 fw-bold border-0 text-gray-400">
                                        <th class="min-w-150px" colspan="2">NAMA</th>
                                        <th class="text-end min-w-150px" colspan="2">TOTAL PENJUALAN</th>
                                    </tr>
                                </thead>
                                <!--end::Table head-->

                                <!--begin::Table body-->
                                <tbody>
                                    <tr>
                                        <td class="" colspan="2">
                                            <span
                                                class="text-gray-800 fw-bold text-hover-primary mb-1 fs-6">Pembersihan</span>
                                        </td>

                                        <td class="pe-0" colspan="2">
                                            <div class="d-flex justify-content-end">
                                                <span
                                                    class="text-gray-800 fw-bold fs-6 me-1">{{ \CustomHelp::idr(50000) }}</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                                <!--end::Table body-->
                            </table>
                            <!--end::Table-->
                        </div>
                        <!--end::Table container-->
                    </div>
                    <!--end::Body-->
                </div>
                <!--end::Table Widget 9-->
            </div>
            <!--end::Col-->

            <!--begin::Col-->
            <div class="col-12">
                <!--begin::Table widget 14-->
                <div class="card card-flush h-md-100">
                    <!--begin::Header-->
                    <div class="card-header pt-7">
                        <!--begin::Title-->
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label fw-bold text-gray-800">Transaksi Hari Ini</span>
                        </h3>
                        <!--end::Title-->
                    </div>
                    <!--end::Header-->
                    <!--begin::Body-->
                    <div class="card-body pt-6">
                        <!--begin::Table container-->
                        <div class="table-responsive">
                            <!--begin::Table-->
                            <table class="table table-row-dashed align-middle gs-0 gy-3 my-0">
                                <!--begin::Table head-->
                                <thead>
                                    <tr class="fs-7 fw-bold text-gray-400 border-bottom-0">
                                        <th class="p-0 pb-3 min-w-100px text-start">INVOICE</th>
                                        <th class="p-0 pb-3 min-w-130px text-end">TOTAL TAGIHAN</th>
                                        <th class="p-0 pb-3 min-w-130px text-end">TOTAL BAYAR</th>
                                        <th class="p-0 pb-3 min-w-155px text-end pe-12">STATUS</th>
                                    </tr>
                                </thead>
                                <!--end::Table head-->
                                <!--begin::Table body-->
                                <tbody>
                                    <tr>
                                        <td><span class="text-gray-600 fw-bold fs-6"INV-02131231</span>
                                        </td>
                                        <td class="text-end pe-0">
                                            <span
                                                class="text-gray-600 fw-bold fs-6">{{ \CustomHelp::idr(50000) }}</span>
                                        </td>
                                        <td class="text-end pe-0">
                                            <span
                                                class="text-gray-600 fw-bold fs-6">{{ \CustomHelp::idr(50000) }}</span>
                                        </td>
                                        <td class="text-end pe-12">
                                            <span class="badge py-3 px-4 fs-7 badge-light-primary">selesai</span>
                                        </td>
                                    </tr>
                                </tbody>
                                <!--end::Table body-->
                            </table>
                        </div>
                        <!--end::Table-->
                    </div>
                    <!--end: Card Body-->
                </div>
                <!--end::Table widget 14-->
            </div>
            <!--end::Col-->
        </div>
        <!--end::Row-->
    @endif

</x-base-layout>
