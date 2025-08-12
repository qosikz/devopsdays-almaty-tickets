<?php

namespace App\Http\Controllers;

use App\Helpers\UserService;
use App\Models\Role;
use Illuminate\Http\Request;
use App\Models\Visitor;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Mail\VisitorMail;
use App\Mail\NotifyMail;
use App\Mail\TildaMail;
use PDF;

class VisitorsController extends Controller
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
        $visitors = Visitor::orderBy('id', 'DESC')->get();
    
        $total = Visitor::where('type', 'visitor')
          ->where(function($query) {
                $query->where('payment_status', 'Paid')->orWhere('payment_status', 'Entered');
            })  
                                         
        ->count();
        $totalSpeakers = Visitor::where('type', 'speaker')
          ->where(function($query) {
                $query->where('payment_status', 'Paid')->orWhere('payment_status', 'Entered');
            })  
                                         
        ->count();
        $totalOrganizers = Visitor::where('type', 'organizer')
          ->where(function($query) {
                $query->where('payment_status', 'Paid')->orWhere('payment_status', 'Entered');
            })  
                                         
        ->count();
        $totalSponsors = Visitor::where('type', 'sponsor')
          ->where(function($query) {
                $query->where('payment_status', 'Paid')->orWhere('payment_status', 'Entered');
            })  
                                         
        ->count();
        $totalFree = Visitor::where('type', 'free')
          ->where(function($query) {
                $query->where('payment_status', 'Paid')->orWhere('payment_status', 'Entered');
            })  
                                         
        ->count();

        $totalAll = $total + $totalSpeakers + $totalOrganizers + $totalSponsors + $totalFree;
        return view(
            'admin.content.visitors.index',
            [
              'visitors'          => $visitors,
              'total'             => $total,
              'totalSpeakers'     => $totalSpeakers,
              'totalOrganizers'   => $totalOrganizers,
              'totalSponsors'     => $totalSponsors,
              'totalFree'     => $totalFree,
              'totalAll'          => $totalAll,
            ]
        );
    }
    
    public function paid(Request $request)
    {
        $visitors = Visitor::where('payment_status', 'Paid')->orWhere('payment_status', 'Entered')->orderBy('id', 'DESC')->get();
    
        $total = Visitor::where('type', 'visitor')
          ->where(function($query) {
                $query->where('payment_status', 'Paid')->orWhere('payment_status', 'Entered');
            })  
                                         
        ->count();
        $totalSpeakers = Visitor::where('type', 'speaker')
          ->where(function($query) {
                $query->where('payment_status', 'Paid')->orWhere('payment_status', 'Entered');
            })  
                                         
        ->count();
        $totalOrganizers = Visitor::where('type', 'organizer')
          ->where(function($query) {
                $query->where('payment_status', 'Paid')->orWhere('payment_status', 'Entered');
            })  
                                         
        ->count();
      
          $totalSponsors = Visitor::where('type', 'sponsor')
          ->where(function($query) {
                $query->where('payment_status', 'Paid')->orWhere('payment_status', 'Entered');
            })  
                                         
        ->count();
        $totalFree = Visitor::where('type', 'free')
          ->where(function($query) {
                $query->where('payment_status', 'Paid')->orWhere('payment_status', 'Entered');
            })  
                                         
        ->count();

        $totalAll = $total + $totalSpeakers + $totalOrganizers + $totalSponsors + $totalFree;
      

        return view(
            'admin.content.visitors.index',
            [
              'visitors'          => $visitors,
              'total'             => $total,
              'totalSpeakers'     => $totalSpeakers,
              'totalOrganizers'   => $totalOrganizers,
              'totalFree'     => $totalFree,
              'totalSponsors'     => $totalSponsors,
              'totalAll'          => $totalAll,
            ]
        );
    }
    public function september(Request $request)
    {
        $visitors = Visitor::where('payment_status', 'Paid')->where('created_at','>=', '2023-09-01 00:00')->orderBy('id', 'DESC')->get();
    
        $total = Visitor::where('type', 'visitor')
          ->where(function($query) {
                $query->where('payment_status', 'Paid')->orWhere('payment_status', 'Entered');
            })  
                                         
        ->count();
        $totalSpeakers = Visitor::where('type', 'speaker')
          ->where(function($query) {
                $query->where('payment_status', 'Paid')->orWhere('payment_status', 'Entered');
            })  
                                         
        ->count();
        $totalOrganizers = Visitor::where('type', 'organizer')
          ->where(function($query) {
                $query->where('payment_status', 'Paid')->orWhere('payment_status', 'Entered');
            })  
                                         
        ->count();
      
          $totalSponsors = Visitor::where('type', 'sponsor')
          ->where(function($query) {
                $query->where('payment_status', 'Paid')->orWhere('payment_status', 'Entered');
            })  
                                         
        ->count();
        $totalFree = Visitor::where('type', 'free')
          ->where(function($query) {
                $query->where('payment_status', 'Paid')->orWhere('payment_status', 'Entered');
            })  
                                         
        ->count();

        $totalAll = $total + $totalSpeakers + $totalOrganizers + $totalSponsors + $totalFree;
      

        return view(
            'admin.content.visitors.index',
            [
              'visitors'          => $visitors,
              'total'             => $total,
              'totalSpeakers'     => $totalSpeakers,
              'totalOrganizers'   => $totalOrganizers,
              'totalFree'     => $totalFree,
              'totalSponsors'     => $totalSponsors,
              'totalAll'          => $totalAll,
            ]
        );
    }
    
    public function unpaid(Request $request)
    {
        $visitors = Visitor::where('payment_status', 'Not payed')->orderBy('id', 'DESC')->get();
    
        $total = Visitor::where('type', 'visitor')
          ->where(function($query) {
                $query->where('payment_status', 'Paid')->orWhere('payment_status', 'Entered');
            })  
                                         
        ->count();
        $totalSpeakers = Visitor::where('type', 'speaker')
          ->where(function($query) {
                $query->where('payment_status', 'Paid')->orWhere('payment_status', 'Entered');
            })  
                                         
        ->count();
        $totalOrganizers = Visitor::where('type', 'organizer')
          ->where(function($query) {
                $query->where('payment_status', 'Paid')->orWhere('payment_status', 'Entered');
            })  
                                         
        ->count();
          $totalSponsors = Visitor::where('type', 'sponsor')
          ->where(function($query) {
                $query->where('payment_status', 'Paid')->orWhere('payment_status', 'Entered');
            })  
                                         
        ->count();
        $totalFree = Visitor::where('type', 'free')
          ->where(function($query) {
                $query->where('payment_status', 'Paid')->orWhere('payment_status', 'Entered');
            })  
                                         
        ->count();

        $totalAll = $total + $totalSpeakers + $totalOrganizers + $totalSponsors + $totalFree;
      

        return view(
            'admin.content.visitors.index',
            [
              'visitors'          => $visitors,
              'total'             => $total,
              'totalSpeakers'     => $totalSpeakers,
              'totalOrganizers'   => $totalOrganizers,
              'totalSponsors'     => $totalSponsors,
              'totalFree'     => $totalFree,
              'totalAll'          => $totalAll,
            ]
        );
    }

    public function check(Request $request)
    {

        $visitor = Visitor::where('email', $request->email)->first();
        $statuses = ['Entered'];
        return view(
            'admin.content.visitors.check',
            [
                'user'          => $visitor,
                'statuses' => $statuses
            ]
        );
    }

    public function create(Request $request)
    {
      $statuses = ['Paid', 'Not payed'];
      $types = ['visitor', 'organizer', 'speaker', 'sponsor', 'free'];
      $sizes = ['C мерчем', 'Без мерча'];
        return view(
            'admin.content.visitors.create',
            [
              'statuses' => $statuses,
              'types'    => $types,
              'sizes' => $sizes,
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
                'email'          => 'required|string|max:200',
                'phone'          => 'required|string|max:200',
            ]
        );


        $data = $request->all();
        $data['came_from'] = 'admin';

        $visitor   = Visitor::create($data);

        $filename =  '/img/qr-code/img-' . $visitor->email . time() . '.png';
        $data = [
          'email' => $visitor->email,
          'name' => $filename,
        ];


        $image = \QrCode::format('png')
                 ->size(200)->errorCorrection('H')
                ->generate('https://tickets.devopsdays.kz/check-visitor?email=' . $visitor->email);
        $output_file = $filename;
        Storage::disk('public')->put($output_file, $image, 'public');

        $pdf = PDF::loadView('admin.content.ticket', $data);

        $content = $pdf->download()->getOriginalContent();

        $pdfname = $visitor->email . '_' . time() . '.pdf';
        Storage::put('public/tickets/' . $pdfname, $content);
        $data['pdf_path'] = $pdfname;
        Mail::to($visitor->email)->send(new VisitorMail($data));
        
        return redirect()->route(
            'visitors.index', ['success' => 'Пользователь успешно создан.']
        );
    }



    public function edit($id)
    {
        $user  = Visitor::where('id', $id)->first();
        $statuses = ['Paid', 'Not payed'];
        $types = ['visitor', 'organizer', 'speaker', 'sponsor', 'free'];
        $sizes = ['C мерчем', 'Без мерча'];


        return view(
            'admin.content.visitors.edit',
            [
                'user'     => $user,
                'statuses' => $statuses,
                'types'    => $types,
                'sizes'    => $sizes,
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
                'email'          => 'required|string|max:200',
                'phone'          => 'required|string|max:200',
            ]
        );
  
        $visitor = Visitor::where('id', $id)->first();

        $visitor->update($request->toArray());

        return redirect()->route(
            'visitors.index',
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
