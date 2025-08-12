<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\User;
use App\Models\Visitor;
use App\Models\VisitorOnline;
use App\Models\Legal;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Mail\VisitorMail;
use App\Mail\NotifyMail;
use App\Mail\LegalMail;

use App\Mail\TildaMail;
use PDF;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
       $lang = "ru";

       if ($request['lang'] != "" )
       {
          switch ($request['lang']) {
            case "qaz":
                $lang = "qaz";
                break;
            case "en":
                $lang = "eng";
                break;
          }
       }
       

       //$checkVisitorLimit = Visitor::where('payment_status', 'Paid')->where('type', 'visitor')->count();
        $checkVisitorLimit = 5;
        if ($lang == "qaz") {
          return view('admin.content.main_qaz', [
            'limit' => $checkVisitorLimit
          ]);
        }
        if ($lang == "eng") {
          return view('admin.content.main_en', [
            'limit' => $checkVisitorLimit
          ]);
        }
        return view('admin.content.main', [
          'limit' => $checkVisitorLimit
        ]);
    }

    public function email(Request $request)
    {
        $visitor = Visitor::where('email', $request->to)->first();
        $filename =  '/img/qr-code/img-' . $visitor->email . time() . '.png';
        $data = [
          'email' => $visitor->email,
          'name' => $filename,
        ];


        $image = \QrCode::format('png')
                 ->size(200)->errorCorrection('H')
                 ->generate(getenv("app_url") . '/check-visitor?email=' . $visitor->email);
        $output_file = $filename;
        Storage::disk('public')->put($output_file, $image, 'public');

        $pdf = PDF::loadView('admin.content.ticket', $data);

        $content = $pdf->download()->getOriginalContent();

        $pdfname = $visitor->email . '_' . time() . '.pdf';
        Storage::put('public/tickets/' . $pdfname, $content);
        $data['pdf_path'] = $pdfname;
        Mail::to($request->to)->send(new VisitorMail($data));
        
    }
    
    public function tilda(Request $request)
    {
        $data = [
          'email' => $request->email,
          'name' => $request->name,
          'lastname' => $request->lastname,
          'phone' => $request->phone,
          'company' => $request->company,
          'position' => $request->position
        ];


        Mail::to($request->email)->send(new TildaMail($data));
        return;
    }

    public function success()
    {
        return view('admin.content.success');
    }
    
    public function visitor(Request $request)
    {
        $request->validate(
            [
                'lastname'       => 'required|string|max:200',
                'firstname'      => 'required|string|max:200',
                'email'          => 'required|string|max:200',
                'phone'          => 'required|string|max:200',
            ]
        );

        $checkVisitor = Visitor::where('email', $request->email)->where('payment_status', 'Paid')->first();
        if ($checkVisitor != null) {
          return response()->json([
             'status' => 'email уже есть',
          ], 200);
        }
        
        $checkVisitor = Visitor::where('email', $request->email)->where('payment_status', 'Entered')->first();
        if ($checkVisitor != null) {
          return response()->json([
             'status' => 'email уже есть',
          ], 200);
        }

        $checkVisitorNotPayed = Visitor::where('email', $request->email)->where('payment_status', 'Not payed')->first();

        if ($checkVisitorNotPayed != null) {
          return response()->json([
             'status' => 'success',
          ], 200);
        }

        $data = $request->all();
        $data['payment_status'] = 'Not payed';
        $data['came_from'] = 'site';

        $user   = Visitor::create($data);

        return response()->json([
           'status' => 'success',
        ], 200);


        /*return response()->json([
           'status' => 'email уже есть',
        ], 200);*/

        /*return redirect()->route(
            'main.success'
        );*/
    }


    public function online(Request $request)
    {
        $request->validate(
            [
                'lastname'       => 'required|string|max:200',
                'firstname'      => 'required|string|max:200',
                'email'          => 'required|string|max:200',
                'phone'          => 'required|string|max:200',
            ]
        );

        $checkVisitor = VisitorOnline::where('email', $request->email)->where('payment_status', 'Paid')->first();
        if ($checkVisitor != null) {
          return response()->json([
             'status' => 'email уже есть',
          ], 200);
        }
        
        $checkVisitor = VisitorOnline::where('email', $request->email)->where('payment_status', 'Entered')->first();
        if ($checkVisitor != null) {
          return response()->json([
             'status' => 'email уже есть',
          ], 200);
        }

        $checkVisitorNotPayed = VisitorOnline::where('email', $request->email)->where('payment_status', 'Not payed')->first();

        if ($checkVisitorNotPayed != null) {
          return response()->json([
             'status' => 'success',
          ], 200);
        }

        $data = $request->all();
        $data['payment_status'] = 'Not payed';
        $data['came_from'] = 'site';

        $user   = VisitorOnline::create($data);

        return response()->json([
           'status' => 'success',
        ], 200);


        /*return response()->json([
           'status' => 'email уже есть',
        ], 200);*/

        /*return redirect()->route(
            'main.success'
        );*/
    }


    public function legal(Request $request)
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
                'legal_phone'          => 'required|string|max:200',
            ]
        );

        $checkVisitor = Legal::where('legal_email', $request->legal_email)->where('status', 'Processed')->first();
        if ($checkVisitor != null) {
          return response()->json([
             'status' => 'email уже есть',
          ], 200);
        }
        
        $checkVisitor = Legal::where('legal_email', $request->legal_email)->where('status', 'Entered')->first();
        if ($checkVisitor != null) {
          return response()->json([
             'status' => 'email уже есть',
          ], 200);
        }

        $checkVisitorNotPayed = Legal::where('legal_email', $request->legal_email)->where('status', 'New')->first();

        if ($checkVisitorNotPayed != null) {
          return response()->json([
             'status' => 'success',
          ], 200);
        }

        $data = $request->all();
        $data['status'] = 'New';

        $user   = Legal::create($data);

        return response()->json([
           'status' => 'success',
        ], 200);

    }
  
    public function checkPayment(Request $request)
    {
      Log::debug($request);

      $email = "";
      if ($request['options']['user']['email'] != "") {
        $email = $request['options']['user']['email'];
      }

      if ($email == "") {
        return;
      }

      $visitor = Visitor::where('email', $email)->first();

      if ($visitor == null) {
        //log and return error
        Log::debug("USER NOT FOUND:" . $email);
        return;
      }


      if ($visitor->payment_status == "Paid") {
        Log::debug("USER ALREADY SET PAID:" . $email);
        return response()->json([
          'status' => 'ok',
        ], 200);
      }
      
      $pg_merchant_id = getenv("paybox_merchant_id");
      $secret_key = getenv("paybox_merchant_secret");

      $requestPaybox = [
          'pg_merchant_id'=> $pg_merchant_id,
          'pg_payment_id' => $request->id,
          'pg_salt' => getenv("paybox_merchant_salt"),

      ];

      //generate a signature and add it to the array
      ksort($requestPaybox); //sort alphabetically
      array_unshift($requestPaybox, 'get_status3.php');
      array_push($requestPaybox, $secret_key); //add your secret key (you can take it in your personal cabinet on paybox system)

      $requestPaybox['pg_sig'] = md5(implode(';', $requestPaybox)); // signature

      unset($requestPaybox[0], $requestPaybox[1]);
      
      Log::debug($requestPaybox);
            
      $ch = curl_init();

      curl_setopt($ch, CURLOPT_URL, getenv("paybox_url"));
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
      curl_setopt($ch, CURLOPT_POST, 1);
      $post = $requestPaybox; 
      curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
      Log::debug($post);
      $result = curl_exec($ch);
      if (curl_errno($ch)) {
        Log::debug(curl_error($ch));
          echo 'Error:' . curl_error($ch);
      }
      curl_close($ch);
      
      Log::debug($result);

      $xmlObject = simplexml_load_string($result);
		
      $jsonFormatData = json_encode($xmlObject);
      $resultJson = json_decode($jsonFormatData, true); 
      Log::debug($resultJson);

      //if ($resultJson['pg_transaction_status'] == "ok") {
      if ($resultJson['pg_status'] == "ok") {
      
        $visitor->payment_status = 'Paid';
        $visitor->save();

        $filename =  '/img/qr-code/img-' . $visitor->email . time() . '.png';
        $data = [
          'email' => $visitor->email,
          'name' => $filename,
        ];


        $image = \QrCode::format('png')
                 ->size(200)->errorCorrection('H')
                 ->generate(getenv("app_url") . '/check-visitor?email=' . $visitor->email);
        $output_file = $filename;
        Storage::disk('public')->put($output_file, $image, 'public');
        Log::debug("save storage qr");

        $pdf = PDF::loadView('admin.content.ticket', $data);

        $content = $pdf->download()->getOriginalContent();

        $pdfname = $visitor->email . '_' . time() . '.pdf';
        Storage::put('public/tickets/' . $pdfname, $content);

        $data['pdf_path'] = $pdfname;
        Mail::to($visitor->email)->send(new VisitorMail($data));
      }
      
      return response()->json([
        'status' => 'ok',
      ], 200);
    }

    
}
