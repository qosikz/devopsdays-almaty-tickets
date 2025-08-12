<?php

namespace App\Http\Controllers;

use App\Models\AccessConfig;
use App\Models\Form;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class AccessController extends Controller
{
    private $repository;

    public function __construct(AccessConfig $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index()
    {
        $accesses = $this->repository::with(['forms', 'roles'])
                                ->get()
        ;

        return view(
            'admin.content.accesses.index', [
                                              'accesses' => $accesses,
                                          ]
        );
    }

    /**
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function create()
    {
        $roles = Role::all(['name', 'description']);
        $forms = Form::all(['name', 'description']);

        return view('admin.content.accesses.create', ['roles' => $roles, 'forms' => $forms]);
    }

    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'role' => 'required|string',
                'form' => 'required|string',
            ]
        );

        $role   = Role::where('description', $request->get('role'))
                      ->first(['id'])
        ;
        $form   = Form::where('description', $request->get('form'))
                      ->first(['id'])
        ;
        $access = $this->repository::where(
            [
                'role_id' => $role->id,
                'form_id' => $form->id,
            ]
        )
                              ->first()
        ;

        if (!empty($access)) {
            return Redirect::back()
                           ->withErrors('Пользователь уже имеет данные доступы')
                ;
        }

        $this->repository::create(
            [
                'role_id' => $role->id,
                'form_id' => $form->id,
            ]
        );

        return redirect('accesses')->with('success', 'Доступ предоставлен.');
    }

    /**
     * @param $id
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function destroy($id)
    {
        $this->repository::where('id', $id)
                         ->delete();

        return redirect('accesses')->with('success', 'Доступ удален.');
    }
}
