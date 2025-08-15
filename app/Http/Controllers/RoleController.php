<?php

namespace App\Http\Controllers;

use Flash;
use Response;
use App\Http\Requests;
use App\DataTables\RoleDataTable;
use App\Repositories\RoleRepository;
use App\Http\Requests\CreateRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use Spatie\Permission\Models\Permission;
use App\Http\Controllers\AppBaseController;
use Spatie\Permission\Models\Role as ModelsRole;

class RoleController extends AppBaseController
{
    /** @var RoleRepository $roleRepository*/
    private $roleRepository;

    public function __construct(RoleRepository $roleRepo)
    {
        $this->roleRepository = $roleRepo;
    }

    /**
     * Display a listing of the Role.
     *
     * @param RoleDataTable $roleDataTable
     *
     * @return Response
     */
    public function index(RoleDataTable $roleDataTable)
    {
        // return view('roles.index');
        return $roleDataTable->render('roles.index');
    }

    /**
     * Show the form for creating a new Role.
     *
     * @return Response
     */
    public function create()
    {
        $permissions = Permission::all();

        return view('roles.create', compact('permissions'));
    }

    /**
     * Store a newly created Role in storage.
     *
     * @param CreateRoleRequest $request
     *
     * @return Response
     */
    public function store(CreateRoleRequest $request)
    {
        $input = $request->all();

        $role = ModelsRole::create($input);

        // detail permission
        if (isset($input['permission_id'])) {
            $role->syncPermissions($input['permission_id']);
        }

        Flash::success('data Role berhasil disimpan.');

        return redirect(route('roles.index'));
    }

    /**
     * Display the specified Role.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $role = $this->roleRepository->find($id);

        if (empty($role)) {
            Flash::error('data Role tidak ditemukan');

            return redirect(route('roles.index'));
        }

        return view('roles.show')->with('role', $role);
    }

    /**
     * Show the form for editing the specified Role.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $role = $this->roleRepository->find($id);

        if (empty($role)) {
            Flash::error('data Role tidak ditemukan');

            return redirect(route('roles.index'));
        }
        $permissions = Permission::all();

        $permissions_checked = [];
        if ($ModelsRole = ModelsRole::findById($role->id)) {
            $permissions_checked = $ModelsRole->permissions()->get();
        }

        return view('roles.edit', compact('permissions', 'permissions_checked'))->with('role', $role);
    }

    /**
     * Update the specified Role in storage.
     *
     * @param int $id
     * @param UpdateRoleRequest $request
     *
     * @return Response
     */
    public function update($id, UpdateRoleRequest $request)
    {
        $input = $request->all();

        $modelsRole = ModelsRole::findById($id);

        if (empty($modelsRole)) {
            Flash::error('data Role tidak ditemukan');

            return redirect(route('roles.index'));
        }

        $role = $this->roleRepository->update($request->all(), $id);

        // detail permission
        if (isset($input['permission_id'])) {
            $modelsRole->syncPermissions($input['permission_id']);
        }

        Flash::success('data Role berhasil diedit.');

        return redirect(route('roles.index'));
    }

    /**
     * Remove the specified Role from storage.
     *
     * @param int $id
     *
     * @return Response
     */
    public function destroy($id)
    {
        $modelsRole = ModelsRole::findById($id, 'web');

        if (empty($modelsRole)) {
            Flash::error('data Role tidak ditemukan');

            return $this->sendError('data Role tidak ditemukan.');
        }

        $modelsRole->syncPermissions(null);

        $this->roleRepository->delete($id);

        Flash::success('Role deleted successfully.');

        return $this->sendSuccess('data Role berhasil dihapus.');
    }

    public function initDatatableRole(Request $request)
    {
        $dataTable = new RoleDataTable;

        return $dataTable->initDataTable();
    }
}
