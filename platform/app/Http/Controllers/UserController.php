<?php

namespace App\Http\Controllers;

use App\Helpers\UserService;
use App\Models\Role;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * @var \App\Helpers\UserService
     */
    private UserService $service;

    /**
     * UserController constructor.
     *
     * @param \App\Helpers\UserService $service
     */
    public function __construct(UserService $service)
    {
        $this->service = $service;
    }


    public function index(Request $request)
    {
        $request->validate(['organizationId' => 'required|integer']);
        $users = $this->service->showOrganizationUsers($request->get('organizationId'));

        return view(
            'admin.content.users.index',
            [
                'users'          => $users,
                'organizationId' => $request->get('organizationId'),
            ]
        );
    }


    public function create(Request $request)
    {
        $request->validate(['organizationId' => 'required|integer']);
        $roles = Role::all();

        return view(
            'admin.content.users.create',
            [
                'roles'          => $roles,
                'organizationId' => $request->get('organizationId'),
            ]
        );
    }

    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'lastname'       => 'required|string|max:200',
                'firstname'      => 'required|string|max:200',
                'position'       => 'required|string|max:200',
                'email'          => 'required|string|max:200',
                'login'          => 'required|string|max:200',
                'role'           => 'required|string',
                'organizationId' => 'required|integer',
            ]
        );

        $this->service->addUserForOrganization($request->all());

        return redirect()->route(
            'users.index', ['success' => 'Пользователь успешно создан.', 'organizationId' => $request->get(
                             'organizationId'
                         )]
        );
    }

    /**
     * @param $id
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function show($id)
    {
        $user = $this->service->getUser($id);

        return view(
            'admin.content.users.show',
            [
                'user'           => $user,
                'userRoles'      => $user->roles()
                                         ->first(),
                'organizationId' => $user->organizations->id,
            ]
        );
    }


    public function edit($id)
    {
        $user  = $this->service->getUser($id);
        $roles = Role::all();

        return view(
            'admin.content.users.edit',
            [
                'user'           => $user,
                'roles'          => $roles,
                'userRoles'      => $user->roles()
                                         ->first(),
                'organizationId' => $user->organizations->id,
            ]
        );
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param                          $id
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $request->validate(
            [
                'lastname'       => 'required|string|max:200',
                'firstname'      => 'required|string|max:200',
                'position'       => 'required|string|max:200',
                'email'          => 'required|string|max:200',
                'login'          => 'required|string|max:200',
                'role'           => 'required|string',
                'old_role'       => 'required|integer',
                'organizationId' => 'required|integer',
            ]
        );

        $this->service->updateUser($request->toArray(), $id);

        return redirect()->route(
            'users.index',
            [
                'success'        => 'Пользователь успешно создан.',
                'organizationId' => $request->get('organizationId'),
            ]
        );
    }

    /**
     * @param $id
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $this->service->archiveUser($id);

        return redirect()
            ->back()
            ->with('success', 'Success archived')
            ;
    }

    /**
     * @param $token
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function createPassword($token)
    {
        return view('admin.password', ['token' => $token]);
    }

    public function savePassword(Request $request)
    {
        $request->validate(
            [
                'password' => 'required|string|min:8|confirmed'
            ]
        );

        $data = $this->service->decryptToken($request->get('token'));

        if($this->service->checkEmailVerified($data[0])) {
            return redirect()
                ->back()
                ->withErrors(__('passwords.link'))
                ;
        }

        $this->service->savePassword($data[0], $request->get('password'));

        return redirect('/');
    }
}
