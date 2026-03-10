<?php
namespace App\Http\Controllers;
use App\Models\ArtSamples;
use App\Models\SampleArtOrders;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use DB, Session;

class ArtSamplesController extends Controller {
    public function index($id = '') {
        $activeRecordType = '';

        $freeSamples = ArtSamples::where('e_status', '1')->where('e_sample_type', 'Free');
        if($id != '') {
            $freeSamples = $freeSamples->orderBy(DB::raw('IF(FIELD(id, '.$id.')=0,1,0)'))->orderBy('created_at', 'desc');
        }
        $freeSamples = $freeSamples->get();

        $paidSamples = ArtSamples::where('e_status', '1')->where('e_sample_type', 'Paid');

        if($id != '') {
            $paidSamples = $paidSamples->orderBy(DB::raw('IF(FIELD(id, '.$id.')=0,1,0)'))->orderBy('created_at', 'desc');
        }

        $paidSamples = $paidSamples->get();

        if($id != '') {
            $filtered = $freeSamples->filter(function ($value, $key) use ($id) {
                return $value->id == $id;
            });

            if(count($filtered) > 0) {
                $activeRecordType = 'Free';
            }

            $filtered = $paidSamples->filter(function ($value, $key) use ($id) {
                return $value->id == $id;
            });

            if(count($filtered) > 0) {
                $activeRecordType = 'Paid';
            }
        }

        return View('art_samples', ['meta_title' => 'Art Samples', 'freeSamples' => $freeSamples, 'paidSamples' => $paidSamples, 'active_id' => $id, 'activeRecordType' => $activeRecordType]);
    }

    public function downloadSampleArt($id) {
        $sample = ArtSamples::where('e_status', '1')->where('id', $id)->first();
        if($sample) {
            if(auth()->guard('web')->check()) {
                if($sample->e_sample_type == 'Free') {
                    $record = new SampleArtOrders;
                    $record->i_customer_id = auth()->guard('web')->user()->id;
                    $record->i_sample_art_id = $sample->id;
                    $record->created_at = Carbon::now();
                    if($record->save()) {
                        if(Storage::exists($sample->v_design_file)) {
                            Session::flash('download.in.the.next.request', SITE_URL.'download-file/'.$sample->v_design_file);

                            Session::flash('sample_download_success', 'Thank you for the downloading Digitizer Embroidery Art Sample.');
            
                            return redirect('art-samples');

                            // return Storage::download($sample->v_design_file);
                        }
                    }
                    Session::flash('sample_download_error', 'Something went wrong please try again or contact us.');
                    return redirect('art-samples');

                } else {
                    $record = new SampleArtOrders;
                    $record->i_customer_id = auth()->guard('web')->user()->id;
                    $record->i_sample_art_id = $sample->id;
                    $record->created_at = Carbon::now();
                    if($record->save()) {
                        return $this->redirectPaymentPage($record, $sample);
                    }

                    
                }
            } else {
                Session::put('download_sample_id', $id);
                return redirect('login#login-signup-section');
                // return view('download-sample-customer-form');
            }
        }
    }

    public function sampleArtDownloadResponse($id, Request $request){
        $data = $request->all();
        
        require_once ( base_path('app/Libraries/PayPal/vendor/autoload.php'));
        $client_id = $clientSecretKey = '';
        /*if(env('PAYMENT_MODE') == 'sandbox') {
            $client_id =  env('PAYPAL_SANDBOX_API_CLIENT_ID');
            $clientSecretKey = env('PAYPAL_SANDBOX_API_CLIENT_SECRET') ;
        } else {
            $client_id =  env('PAYPAL_LIVE_API_CLIENT_ID');
            $clientSecretKey = env('PAYPAL_LIVE_API_CLIENT_SECRET') ;
        }*/
        $payPalDetail = [];
        $payPalDetail = getPayPalKey();
        $client_id = $payPalDetail['client_id'];
        $clientSecretKey = $payPalDetail['clientSecretKey'];

        $apiContext = new \PayPal\Rest\ApiContext(
            new \PayPal\Auth\OAuthTokenCredential(
                $client_id,     // ClientID
                $clientSecretKey // ClientSecret
            )
        );

        $apiContext->setConfig([
            'mode' => $payPalDetail['mode']
        ]);

        $payment = \PayPal\Api\Payment::get($data['paymentId'], $apiContext);

        $execution = (new \PayPal\Api\PaymentExecution())
            ->setPayerId($data['PayerID'])
            ->setTransactions($payment->getTransactions());

        try {
            $payment->execute($execution, $apiContext);
            if($payment->state == 'approved') {
                
                $sample = ArtSamples::where('e_status', '1')->where('id', $id)->first();
                
                $order = SampleArtOrders::where('v_paypal_payment_id', $payment->id)->where('i_sample_art_id', $id)->first();
                $order->v_transaction_status = ucfirst($payment->state);
                $order->v_paypal_transaction_id = $payment->transactions[0]->related_resources[0]->sale->id;
                $order->v_transaction_amount = $payment->transactions[0]->amount->total;
                $order->v_transaction_currency = $payment->transactions[0]->amount->currency;
                $order->save();
                
                Session::flash('download.in.the.next.request', SITE_URL.'download-file/'.$sample->v_design_file);
                Session::flash('sample_download_success', 'Thank you for the downloading Digitizer Embroidery Art Sample.');

                return redirect('art-samples');               
            }
        }
        catch (\PayPal\Exception\PayPalConnectionException $ex) {
            $res = $ex->getData();

            $res = json_decode($res, true);

            Session::flash('sample_download_error', $res['details'][0]['issue']);
            return redirect('art-samples');
            
        }
    } 

    public function sampleArtDownloadCancel(Request $request){
        Session::flash('sample_download_error', 'Your order was canceled.');
        return redirect('art-samples');
    } 

    protected function redirectPaymentPage($order, $sample) {
        require_once ( base_path('app/Libraries/PayPal/vendor/autoload.php'));
        $client_id = $clientSecretKey = '';
        /*if(env('PAYMENT_MODE') == 'sandbox') {
            $client_id =  env('PAYPAL_SANDBOX_API_CLIENT_ID');
            $clientSecretKey = env('PAYPAL_SANDBOX_API_CLIENT_SECRET') ;
        } else {
            $client_id =  env('PAYPAL_LIVE_API_CLIENT_ID');
            $clientSecretKey = env('PAYPAL_LIVE_API_CLIENT_SECRET') ;
        }*/
        $payPalDetail = [];
        $payPalDetail = getPayPalKey();
        $client_id = $payPalDetail['client_id'];
        $clientSecretKey = $payPalDetail['clientSecretKey'];

        $apiContext = new \PayPal\Rest\ApiContext(
            new \PayPal\Auth\OAuthTokenCredential(
                $client_id,     // ClientID
                $clientSecretKey // ClientSecret
            )
        );

        $apiContext->setConfig([
            'mode' => $payPalDetail['mode']
        ]);
        
        $payer = new \PayPal\Api\Payer();
        $payer->setPaymentMethod('paypal');

        $item1 = new \PayPal\Api\Item();
        $item1->setName($sample->v_title)
            ->setCurrency('USD')
            ->setQuantity(1)
            ->setPrice($sample->d_price);

        $itemList = new \PayPal\Api\ItemList();
        $itemList->setItems(array($item1));

        $amount = new \PayPal\Api\Amount();
        $amount->setCurrency("USD")->setTotal($sample->d_price);

        $transaction = new \PayPal\Api\Transaction();
        $transaction->setAmount($amount);

        $redirectUrls = new \PayPal\Api\RedirectUrls();
        $redirectUrls->setReturnUrl(SITE_URL.'sample-art-download-response/'.$sample->id)->setCancelUrl(SITE_URL.'sample-art-download-cancel');

        $payment = new \PayPal\Api\Payment();
        $payment->setIntent('sale')
            ->setPayer($payer)
            ->setTransactions(array($transaction))
            ->setRedirectUrls($redirectUrls);

        try {
            $payment->create($apiContext);
            
            $order->v_paypal_payment_id = $payment->id;
            $order->v_transaction_status = ucfirst($payment->state);
            $order->save();

            $url = $payment->getApprovalLink();
            
            return redirect()->to($url);            
        }
        catch (\PayPal\Exception\PayPalConnectionException $ex) {
            $res = $ex->getData();

            $res = json_decode($res, true);

            Session::flash('sample_download_error', $res['details'][0]['issue']);
            return redirect('art-samples');
           
        }

    }

}


?>