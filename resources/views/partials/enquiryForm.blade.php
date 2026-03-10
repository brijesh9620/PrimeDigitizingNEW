@section('js')
    <script src='https://www.google.com/recaptcha/api.js'></script>
@stop
<div class="welcome-form">
    <h4>QUICK ENQUIRY</h4>
    @if(Session::has('success_enquiry'))
        <div class="Metronic-alerts alert alert-success fade in">
            <i class="fa-lg fa fa-check "></i>
            <span class="message">{!!Session::get('success_enquiry')!!}</span>
        </div>
    @endif
    <form action="{{SITE_URL}}submit-enquiry" method="post" id="enquiryFrm">
        <div class="form-row">
            <select name="newclient" required>
                <option value="New Client" {{ (old('newclient') == 'New Client') ? 'selected' : '' }}>New Client</option>
                <option value="Existing Client" {{ (old('newclient') == 'New Client') ? 'selected' : '' }}>Existing Client</option>
            </select>
        </div>
        <div class="form-row">
            <input name="fullname" value="{{ old('fullname') }}" type="text" placeholder="Full Name" required>
            @if ($errors->has('fullname'))
                <span class="help-block help-block-error">{{ $errors->first('fullname') }}</span>
            @endif
        </div>
        <div class="form-row two-col-row radio-block">
            <div class="form-col">
                <input name="width" value="{{ old('width') }}" type="text" placeholder="Width" required>
                @if ($errors->has('v_name'))
                    <span class="help-block help-block-error">{{ $errors->first('width') }}</span>
                @endif
            </div>
            <div class="form-col">
               <input name="height" value="{{ old('height') }}" type="text" placeholder="Height" required>
               @if ($errors->has('height'))
                    <span class="help-block help-block-error">{{ $errors->first('height') }}</span>
                @endif
            </div>
        </div>
        <div class="form-row">
            <select name="sizeunit" required>
                <option value="Inch" {{ (old('sizeunit') == 'Inch') ? 'selected' : '' }}>Inch</option>
                <option value="Centimeter" {{ (old('sizeunit') == 'Centimeter') ? 'selected' : '' }}>Centimeter</option>
            </select>
        </div>
        <div class="form-row two-col-row">
            <div class="form-col">
                <input name="color" value="{{ old('color') }}" type="text" placeholder="No. of colours">
            </div>
            <div class="form-col">
               <input name="formate" value="{{ old('formate') }}" type="text" placeholder="Formate Needed">
            </div>
        </div>
         <div class="form-row">
            <textarea name="message" cols="" rows="" placeholder="Detail of your request">{{ old('message') }}</textarea>
        </div>
        <input type="hidden" name="page_from" value="{{$page_from}}"  />

        <div class="form-row recaptcha-row">
            <div class="g-recaptcha" data-sitekey="{{env('GOOGLE_RECAPTCHA_KEY')}}"> </div>
            @if ($errors->has('g-recaptcha-response'))
                <span class="help-block help-block-error">Please ensure that you are a human! </span>
            @endif
        </div>
        <div class="form-row">
            <input name="" type="submit" value="Send an Enquiry">
        </div>
    </form>
</div>
