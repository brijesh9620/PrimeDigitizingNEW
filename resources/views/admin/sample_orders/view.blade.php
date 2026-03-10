@extends('admin.layouts.default')
@section('content')
<div class="page-content-wrapper">
    <div class="page-content" style="min-height:1100px">
        <div class="portlet box blue-madison">
    		<div class="portlet-title">
    			<div class="caption">
    				<i class="fa fa-eye"></i> {{ $title }}
    			</div>
                <div class="actions">
                    <a href="{{ ADMIN_URL }}cms-pages" class=" btn blue-madison button-previous"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
                </div>
    		</div>
            <div class="portlet-body form">
                <form class="form-horizontal">
                    <div class="form-wizard">
                        <div class="form-body">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Payment ID: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static"><?= $sampleArtOrders->v_paypal_payment_id; ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Transaction ID: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static"><?= $sampleArtOrders->v_paypal_transaction_id; ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Transaction Amount: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static"><?= $sampleArtOrders->v_transaction_amount." ".$sampleArtOrders->v_transaction_currency; ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Transaction Status: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static"><?= $sampleArtOrders->v_transaction_status; ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Transaction Date: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static"><?= date('m/d/Y h:i A',strtotime($sampleArtOrders->created_at)); ?></p>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Customer Name: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static"><?= $sampleArtOrders->customer->v_firstname." ".$sampleArtOrders->customer->v_lastname; ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Customer Email: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static"><?= $sampleArtOrders->customer->v_email; ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Customer Phone: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static"><?= $sampleArtOrders->customer->v_phone; ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Sample Name: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static"><?= $sampleArtOrders->sample_art->v_title; ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Sample Type: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static"><?= $sampleArtOrders->sample_art->e_sample_type; ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Sample Image: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static"><img src="<?php echo $sampleArtOrders->sample_art->v_sample_img; ?>" /> </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"><strong>Sample Current Price: </strong></label>
                                        <div class="col-md-8">
                                            <p class="form-control-static"><?= $sampleArtOrders->sample_art->d_price; ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-9">
                                    <a href="{{ ADMIN_URL }}sample-orders" class=" btn blue-madison button-previous"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@stop
