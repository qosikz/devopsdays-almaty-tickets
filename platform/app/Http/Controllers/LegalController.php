<?php

namespace App\Http\Controllers;

use App\Helpers\UserService;
use App\Models\Role;
use Illuminate\Http\Request;
use App\Models\Legal;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Mail\VisitorMail;
use App\Mail\NotifyMail;
use App\Mail\TildaMail;
use PDF;

class LegalController extends Controller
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
        $visitors = Legal::orderBy('id', 'DESC')->get();
    
        $total = Legal::where(function($query) {
                $query->where('status', 'New')->orWhere('status', 'Processed');
            })                            
        ->count();

        $totalAll = $total;
        return view(
            'admin.content.legal.index',
            [
              'visitors'          => $visitors,
              'total'             => $total,
              'totalAll'          => $totalAll,
            ]
        );
    }

    public function create(Request $request)
    {
      $statuses = ['New', 'Processed'];
        return view(
            'admin.content.legal.create',
            [
              'statuses' => $statuses,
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
                'legal_company_name'       => 'required|string|max:200',
                'legal_adress'      => 'required|string|max:200',
                'legal_bin'          => 'required|string|max:200',
                'legal_iik'          => 'required|string|max:200',
                'legal_bank'          => 'required|string|max:200',
                'legal_bik'          => 'required|string|max:200',
                'legal_ticket_count'          => 'required|string|max:200',
                'legal_email'          => 'required|string|max:200',
            ]
        );


        $data = $request->all();

        $visitor   = Legal::create($data);

        $filename =  '/img/qr-code/img-' . $visitor->email . time() . '.png';
        $data = [
          'email' => $visitor->email,
          'name' => $filename,
        ];

        return redirect()->route(
            'legal.index', ['success' => 'Пользователь успешно создан.']
        );
    }



    public function edit($id)
    {
        $user  = Legal::where('id', $id)->first();
        $statuses = ['New', 'Processed'];
       
        return view(
            'admin.content.legal.edit',
            [
                'user'     => $user,
                'statuses' => $statuses,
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
                'legal_company_name'       => 'required|string|max:200',
                'legal_adress'      => 'required|string|max:200',
                'legal_bin'          => 'required|string|max:200',
                'legal_iik'          => 'required|string|max:200',
                'legal_bank'          => 'required|string|max:200',
                'legal_bik'          => 'required|string|max:200',
                'legal_ticket_count'          => 'required|string|max:200',
                'legal_email'          => 'required|string|max:200',
                'status'          => 'required|string|max:200',
            ]
        );
  
        $visitor = Legal::where('id', $id)->first();

        $visitor->update($request->toArray());

        return redirect()->route(
            'legal.index',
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
