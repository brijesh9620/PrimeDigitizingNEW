<!-- <div class="table-responsive mb-4">
    <table class="table table-striped table-hover table-bordered display responsive nowrap" id="group_table_ajax">
        <thead>
            <tr role="row" class="heading">
                <th>
                    Invoice ID
                </th>
                <th>
                    Total Amount
                </th>
                <th class="actions no-sort">
                    Actions
                </th>
            </tr>
            <tr role="row" class="filter hide">
                <td rowspan="1" colspan="1">
                    <input type="text" name="invoice_id" class="form-control form-filter input-sm"/>
                </td>
                <td rowspan="1" colspan="1">
                    <input type="text" name="total_amount" class="form-control form-filter input-sm"/>
                </td>
                <td rowspan="1" class="actions" colspan="1">
                    <div class="mt-2">
                        <button class="btn btn-sm btn-outline-primary filter-submit mb-1"><i class="fa fa-search"></i> Search</button>
                        <button class="btn btn-sm btn-outline-primary filter-cancel mb-1"><i class="fa fa-times"></i> Reset</button>
                    </div>
                </td>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
</div> -->
<div class="row">
    <div class="col-md-8">
        <div class="card1">
            <form  action="{{ADMIN_URL}}group-invoice/{{$id}}" class="form-horizontal" id="orderReportFrm" method="POST" target="_blank">
                <h3> Order reports </h3>
                <div class="row">
                    <div class="col">
                        <div class="form-group">
                            <label class="col-form-label">Report from <span class="text-danger">*</span></label>
                            <input type="text" class="form-control input-icon required d_starts_date" placeholder="Start Date" id="d_starts_date" name="start_date" value="" autocomplete="off">
                            @if ($errors->has('start_date'))
                            <span class="help-block help-block-error" >{{ $errors->first('start_date') }}</span>
                            @endif 
                        </div>
                    </div> 
                    <div class="col">
                        <div class="form-group">
                            <label class="col-form-label">Report to <span class="text-danger">*</span></label>
                            <input type="text" class="form-control input-icon required d_end_date" placeholder="End Date" id="d_end_date" name="end_date" value="" autocomplete="off">
                            @if ($errors->has('end_date'))
                            <span class="help-block help-block-error" >{{ $errors->first('end_date') }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <div class="form-group">
                            <label class="col-form-label">Order type <span class="text-danger">*</span></label>
                            <div class="row">
                                <div class="col-4">
                                    <div class="n-chk">
                                        <label class="new-control new-checkbox checkbox-primary">
                                            <input type="checkbox" class="new-control-input switch required-least-one" name="digitizing" id="order_type1" value="1" groupid="order_type">
                                            <span class="new-control-indicator"></span>Digitizing
                                        </label>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="n-chk">
                                        <label class="new-control new-checkbox checkbox-primary">
                                            <input type="checkbox" class="new-control-input switch" name="vector_art" id="order_type2" value="1" groupid="order_type">
                                            <span class="new-control-indicator"></span>Vector Art
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> 
                </div>

                <div class="row">
                    <div class="col">
                        <div class="form-group">
                            <label class="col-form-label">Order status <span class="text-danger">*</span></label>
                            <div class="row">
                                <div class="col-4">
                                    <div class="n-chk">
                                        <label class="new-control new-checkbox checkbox-primary">
                                            <input type="checkbox" class="new-control-input switch required-least-one" name="all" id="order_status_select_all" value="1" groupid="order_status">
                                            <span class="new-control-indicator"></span>All
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-4">
                                    <div class="n-chk">
                                        <label class="new-control new-checkbox checkbox-primary">
                                            <input type="checkbox" class="new-control-input switch order_status" name="quote_requested" id="order_status1" value="1" groupid="order_status">
                                            <span class="new-control-indicator"></span> Quote requested
                                        </label>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="n-chk">
                                        <label class="new-control new-checkbox checkbox-primary">
                                            <input type="checkbox" class="new-control-input switch order_status" name="quote_received" id="order_status2" value="1" groupid="order_status">
                                            <span class="new-control-indicator"></span>Quote received
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-4">
                                    <div class="n-chk">
                                        <label class="new-control new-checkbox checkbox-primary">
                                            <input type="checkbox" class="new-control-input switch order_status" name="new_order" id="order_status3" value="1" groupid="order_status">
                                            <span class="new-control-indicator"></span>New order
                                        </label>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="n-chk">
                                        <label class="new-control new-checkbox checkbox-primary">
                                            <input type="checkbox" class="new-control-input switch order_status" name="order_cancelled" id="order_status4" value="1" groupid="order_status">
                                            <span class="new-control-indicator"></span>Order canceled
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-4">
                                    <div class="n-chk">
                                        <label class="new-control new-checkbox checkbox-primary">
                                            <input type="checkbox" class="new-control-input switch order_status" name="order_in_process" id="order_status5" value="1" groupid="order_status">
                                            <span class="new-control-indicator"></span>Order in process
                                        </label>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="n-chk">
                                        <label class="new-control new-checkbox checkbox-primary">
                                            <input type="checkbox" class="new-control-input switch order_status" name="ready" id="order_status6" value="1" groupid="order_status">
                                            <span class="new-control-indicator"></span>Ready
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-4">
                                    <div class="n-chk">
                                        <label class="new-control new-checkbox checkbox-primary">
                                            <input type="checkbox" class="new-control-input switch order_status" name="request_edit" id="order_status7" value="1" groupid="order_status">
                                            <span class="new-control-indicator"></span>Request edit
                                        </label>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="n-chk">
                                        <label class="new-control new-checkbox checkbox-primary">
                                            <input type="checkbox" class="new-control-input switch order_status" name="request_edit_cancelled" id="order_status8" value="1" groupid="order_status">
                                            <span class="new-control-indicator"></span>Request edit canceled
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-4">
                                    <div class="n-chk">
                                        <label class="new-control new-checkbox checkbox-primary">
                                            <input type="checkbox" class="new-control-input switch order_status" name="paid" id="order_status9" value="1" groupid="order_status">
                                            <span class="new-control-indicator"></span>Paid
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> 
                </div>

                <div class="row">
                    <div class="col">
                        <div class="form-group">
                            <label class="col-form-label">Report type <span class="text-danger">*</span></label>
                            <div class="row">
                                <div class="col-4">
                                    <div class="n-chk">
                                        <label class="new-control new-checkbox checkbox-primary">
                                            <input type="checkbox" class="new-control-input switch required-least-one" name="invoice_report" id="report_type2" value="1" groupid="order_report_type">
                                            <span class="new-control-indicator"></span>Invoice report
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> 
                </div>

                <button type="submit" class="btn btn-primary" id="profile-btn" > Generate report</button>
            </form>
        </div>
    </div>
</div>