<a class="btn btn-sm btn-light btn-active-light-primary" data-kt-menu-placement="bottom-end" data-kt-menu-trigger="click"
    href="#">
    Aksi
    {!! theme()->getSvgIcon('icons/duotune/arrows/arr072.svg') !!}
</a>
<!--begin::Menu-->
<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-125px py-4"
    data-kt-menu="true">
    <div class="menu-item px-3">
        <a class="menu-link px-3" href="@{{ route($config->prefixes->getRoutePrefixWith('.') . $config->modelNames->camelPlural . '.show', $item->id) }}">
            <i class="fa fa-eye"></i>&nbsp;&nbsp;Detail
        </a>
    </div>

    <div class="menu-item px-3">
        <a class="menu-link px-3" href="@{{ route($config->prefixes->getRoutePrefixWith('.') . $config->modelNames->camelPlural . '.edit', $item->id) }}">
            <i class="fa fa-edit"></i>&nbsp;&nbsp;Edit
        </a>
    </div>
    <div class="menu-item px-3">
        <a class="menu-link px-3 btn-delete" data-remote="@{{ route($config->prefixes->getRoutePrefixWith('.') . $config->modelNames->camelPlural . '.destroy', $item->id) }}" href="#">
            <i class="fa fa-trash"></i>&nbsp;&nbsp;Hapus
        </a>
    </div>
</div>
