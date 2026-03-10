@if(auth()->guard('admin')->user()->e_user_type == 'Admin')
<div class="col-md-8" style="text-align: right;">
    <div style="display: inline-block;">
        <label class="control-label" style="margin-top: 6px; margin-right: 5px;"> Search Order: </label>
        <input type="text" class="form-control input-icon" name="search_order_id" placeholder="Order Id" id="search_order_id" style="width: 200px;display: inline; margin-right: 5px;vertical-align: middle;"/>
        <button type="button" class="btn blue-madison " id="search_order_btn">Search</button>
        <span id="order_search_error" class="help-block help-block-error hide" style="text-align: left; margin-left: 95px;">Order Id not found.</span>
    </div>  
</div>
@endif