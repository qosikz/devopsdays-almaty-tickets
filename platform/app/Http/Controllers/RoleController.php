<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Status;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index()
    {
        $roles = Role::with('statuses')
                     ->get()
        ;

        return view(
            'admin.content.roles.index', [
                                           'roles' => $roles,
                                       ]
        );
    }

    /**
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function create()
    {
        return view('admin.content.roles.create');
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Role         $role
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function store(Request $request, Role $role)
    {
        $request->validate(
            [
                'role_name'        => 'required|string',
                'role_description' => 'required|string',
            ]
        );

        $role->create(
            [
                'name'        => $request->get('role_name'),
                'description' => $request->get('role_description'),
                'status_id'   => Status::where('name', 'ACTIVE')
                                       ->first()->id,
            ]
        );

        return redirect('roles')->with('success', 'Role created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return \Illuminate\Http\Response
     */
//    public function show($id)
//    {
//        //
//    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     */
    public function edit($id)
    {
        $role     = Role::with('statuses')
                        ->where('id', $id)
                        ->first()
        ;
        $statuses = Status::all();

        return view('admin.content.roles.edit', ['role' => $role, 'statuses' => $statuses]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int                      $id
     *
     */
    public function update(Request $request, $id)
    {
        $request->validate(
            [
                'role_name'        => 'required|string',
                'role_description' => 'required|string',
                'role_status'      => 'required|in:ARCHIVE,ACTIVE',
            ]
        );

        Role::where('id', $id)
            ->update(
                [
                    'name'        => $request['role_name'],
                    'description' => $request['role_description'],
                    'status_id'   => Status::where('name', $request->get('role_status'))
                                           ->first()->id,
                ]
            )
        ;

        return redirect('/roles')->with('success', 'Изменения сохранены');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return \Illuminate\Http\Response
     */
//    public function destroy($id)
//    {
//        //
//    }
}
