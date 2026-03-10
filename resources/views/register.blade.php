@extends('layouts.default')

@section('css')

@stop

@section('js')
<script src="{{ SITE_URL }}front/js/login.js"></script>
<!-- <script src="{{ SITE_URL }}front/js/custom_validation.js"></script> -->
<script src='https://www.google.com/recaptcha/api.js'></script>
@stop

@section('content')

<?php
    $data = getCurrentControllerAction();
    $param = last(explode('/', url()->current()));
    $explode_data = explode("||", $data);
    $curr_controller = $explode_data[0];
    $curr_action = $explode_data[1];
?>

<section class="login-bg login-page inner-page signup-page" id="main_block"  style="background: url({{ $image }}) no-repeat top center; background-size: 100% 100%;">
    <input type="hidden" name="image" id="image" value="{{$image}}">
    <div class="inner-content">
        <div class="container">
            <!-- Alert Message -->
            <div class="row">
                <div class="col-12">
                    @if(Session::has('signup_message'))
                    <div class="Metronic-alerts alert alert-success fade in show">
                        <i class="success-logo"><img src="front/images/success-i.png"></i>
                        <span class="message">{!!Session::get('signup_message')!!}</span>
                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"><path id="Path_35" data-name="Path 35" d="M10,18a8,8,0,1,1,8-8A8,8,0,0,1,10,18Zm0-1.6A6.4,6.4,0,1,0,3.6,10,6.4,6.4,0,0,0,10,16.4Zm0-7.531,2.262-2.263,1.132,1.132L11.131,10l2.263,2.262-1.132,1.132L10,11.131,7.738,13.394,6.606,12.262,8.869,10,6.606,7.738,7.738,6.606Z" transform="translate(-2 -2)" fill="#637483"/></svg></button>
                    </div>
                    @endif
                </div>
            </div>
            <!-- End Alert Message -->
            <!-- Content -->
            <div class="row login-content">
                <div class="col-12 col-md-12 col-lg-12 mx-auto">
                    <div class="login-form-box login-signup-section inner">
                        <a href="{{ SITE_URL }}" class="theme-logo"><img src="{{FRONT_ASSET_URL}}images/theme-logo.png" alt="Prime" /></a>
                        <!-- Login page Menu -->
                        <ul class="signup-link">
                            @if($curr_controller == 'Authenticate' && in_array($curr_action, ['index', 'forgotPassword']))
                            <li>New user?<a class="btn-link" href="{{ SITE_URL }}signup" id="signup">Sign up</a></li>
                            @elseif(($curr_controller == 'Authenticate' && $curr_action=='signup') || $param == 'signup')
                            <li>Already have an account?<a class="btn-link" href="javascript:void(0);" id="signin">Sign in</a></li>
                            @endif
                        </ul>
                        <!-- End Login page Menu -->

                        <form class="form-ac" action="{{ SITE_URL }}signup" method="POST" name="signupFrm" id="signupFrm">
                            <div class="form-row">
                                <label class="col-form-label">Full name<span class="text-danger">*</span></label>
                                <input name="firstname" type="text" placeholder="Full Name" class="form-control required" value="{{Request::old('firstname')}}">
                                    @if ($errors->has('firstname'))
                                    <span class="help-block help-block-error">{{ $errors->first('firstname') }}</span>
                                    @endif
                            </div>
                            <!-- <div class="form-row">
                                <label>Last Name</label>
                                <input name="lastname" type="text" placeholder="" class="required" value="{{ old('lastname', '') }}">
                                @if ($errors->has('lastname'))
                                <span class="help-block help-block-error">{{ $errors->first('lastname') }}</span>
                                @endif
                            </div> -->
                            <div class="form-row">
                                <label class="col-form-label">Username<span class="text-danger">*</span></label>
                                <input name="username" type="text" placeholder="Username" class="form-control required" autocomplete="off" value="{{ old('username', '') }}">
                                    @if ($errors->has('username'))
                                    <span class="help-block help-block-error">{{ $errors->first('username') }}</span>
                                    @endif
                            </div>
                            <div class="form-row">
                                <label class="col-form-label">Email ID<span class="text-danger">*</span></label>
                                <input name="email" type="email" placeholder="Email" class="form-control required" autocomplete="off" value="{{ old('email', '') }}">
                                    @if ($errors->has('email'))
                                    <span class="help-block help-block-error">{{ $errors->first('email') }}</span>
                                    @endif
                            </div>
                            <div class="form-row">
                                <label class="col-form-label">Password<span class="text-danger">*</span></label>
                                <input name="password" type="password" placeholder="Password" class="form-control required" autocomplete="off" id="signup_password" >
                                    @if ($errors->has('password'))
                                    <span class="help-block help-block-error">{{ $errors->first('password') }}</span>
                                    @endif
                            </div>
                            <div class="form-row">
                                <label class="col-form-label">Confirm password<span class="text-danger">*</span></label>
                                <input name="confirmpassword" type="password" placeholder="Confirm Password" class="form-control required" equalTo="signup_password" >
                                    @if ($errors->has('confirmpassword'))
                                    <span class="help-block help-block-error">{{ $errors->first('confirmpassword') }}</span>
                                    @endif
                            </div>
                            <!-- <div class="form-row">
                                <span style="display: flex;">
                                    <select style="margin-right: 5px; padding-top: 4px; font-size: 14px; width: 160px"
                                            name="countryCode" id="">
                                        <option data-countryCode="DZ" value="213">Algeria (+213)</option>
                                        <option data-countryCode="AD" value="376">Andorra (+376)</option>
                                        <option data-countryCode="AO" value="244">Angola (+244)</option>
                                        <option data-countryCode="AI" value="1264">Anguilla (+1264)</option>
                                        <option data-countryCode="AG" value="1268">Antigua &amp; Barbuda (+1268)</option>
                                        <option data-countryCode="AR" value="54">Argentina (+54)</option>
                                        <option data-countryCode="AM" value="374">Armenia (+374)</option>
                                        <option data-countryCode="AW" value="297">Aruba (+297)</option>
                                        <option data-countryCode="AU" value="61">Australia (+61)</option>
                                        <option data-countryCode="AT" value="43">Austria (+43)</option>
                                        <option data-countryCode="AZ" value="994">Azerbaijan (+994)</option>
                                        <option data-countryCode="BS" value="1242">Bahamas (+1242)</option>
                                        <option data-countryCode="BH" value="973">Bahrain (+973)</option>
                                        <option data-countryCode="BD" value="880">Bangladesh (+880)</option>
                                        <option data-countryCode="BB" value="1246">Barbados (+1246)</option>
                                        <option data-countryCode="BY" value="375">Belarus (+375)</option>
                                        <option data-countryCode="BE" value="32">Belgium (+32)</option>
                                        <option data-countryCode="BZ" value="501">Belize (+501)</option>
                                        <option data-countryCode="BJ" value="229">Benin (+229)</option>
                                        <option data-countryCode="BM" value="1441">Bermuda (+1441)</option>
                                        <option data-countryCode="BT" value="975">Bhutan (+975)</option>
                                        <option data-countryCode="BO" value="591">Bolivia (+591)</option>
                                        <option data-countryCode="BA" value="387">Bosnia Herzegovina (+387)</option>
                                        <option data-countryCode="BW" value="267">Botswana (+267)</option>
                                        <option data-countryCode="BR" value="55">Brazil (+55)</option>
                                        <option data-countryCode="BN" value="673">Brunei (+673)</option>
                                        <option data-countryCode="BG" value="359">Bulgaria (+359)</option>
                                        <option data-countryCode="BF" value="226">Burkina Faso (+226)</option>
                                        <option data-countryCode="BI" value="257">Burundi (+257)</option>
                                        <option data-countryCode="KH" value="855">Cambodia (+855)</option>
                                        <option data-countryCode="CM" value="237">Cameroon (+237)</option>
                                        <option data-countryCode="CA" value="1">Canada (+1)</option>
                                        <option data-countryCode="CV" value="238">Cape Verde Islands (+238)</option>
                                        <option data-countryCode="KY" value="1345">Cayman Islands (+1345)</option>
                                        <option data-countryCode="CF" value="236">Central African Republic (+236)</option>
                                        <option data-countryCode="CL" value="56">Chile (+56)</option>
                                        <option data-countryCode="CN" value="86">China (+86)</option>
                                        <option data-countryCode="CO" value="57">Colombia (+57)</option>
                                        <option data-countryCode="KM" value="269">Comoros (+269)</option>
                                        <option data-countryCode="CG" value="242">Congo (+242)</option>
                                        <option data-countryCode="CK" value="682">Cook Islands (+682)</option>
                                        <option data-countryCode="CR" value="506">Costa Rica (+506)</option>
                                        <option data-countryCode="HR" value="385">Croatia (+385)</option>
                                        <option data-countryCode="CU" value="53">Cuba (+53)</option>
                                        <option data-countryCode="CY" value="90392">Cyprus North (+90392)</option>
                                        <option data-countryCode="CY" value="357">Cyprus South (+357)</option>
                                        <option data-countryCode="CZ" value="42">Czech Republic (+42)</option>
                                        <option data-countryCode="DK" value="45">Denmark (+45)</option>
                                        <option data-countryCode="DJ" value="253">Djibouti (+253)</option>
                                        <option data-countryCode="DM" value="1809">Dominica (+1809)</option>
                                        <option data-countryCode="DO" value="1809">Dominican Republic (+1809)</option>
                                        <option data-countryCode="EC" value="593">Ecuador (+593)</option>
                                        <option data-countryCode="EG" value="20">Egypt (+20)</option>
                                        <option data-countryCode="SV" value="503">El Salvador (+503)</option>
                                        <option data-countryCode="GQ" value="240">Equatorial Guinea (+240)</option>
                                        <option data-countryCode="ER" value="291">Eritrea (+291)</option>
                                        <option data-countryCode="EE" value="372">Estonia (+372)</option>
                                        <option data-countryCode="ET" value="251">Ethiopia (+251)</option>
                                        <option data-countryCode="FK" value="500">Falkland Islands (+500)</option>
                                        <option data-countryCode="FO" value="298">Faroe Islands (+298)</option>
                                        <option data-countryCode="FJ" value="679">Fiji (+679)</option>
                                        <option data-countryCode="FI" value="358">Finland (+358)</option>
                                        <option data-countryCode="FR" value="33">France (+33)</option>
                                        <option data-countryCode="GF" value="594">French Guiana (+594)</option>
                                        <option data-countryCode="PF" value="689">French Polynesia (+689)</option>
                                        <option data-countryCode="GA" value="241">Gabon (+241)</option>
                                        <option data-countryCode="GM" value="220">Gambia (+220)</option>
                                        <option data-countryCode="GE" value="7880">Georgia (+7880)</option>
                                        <option data-countryCode="DE" value="49">Germany (+49)</option>
                                        <option data-countryCode="GH" value="233">Ghana (+233)</option>
                                        <option data-countryCode="GI" value="350">Gibraltar (+350)</option>
                                        <option data-countryCode="GR" value="30">Greece (+30)</option>
                                        <option data-countryCode="GL" value="299">Greenland (+299)</option>
                                        <option data-countryCode="GD" value="1473">Grenada (+1473)</option>
                                        <option data-countryCode="GP" value="590">Guadeloupe (+590)</option>
                                        <option data-countryCode="GU" value="671">Guam (+671)</option>
                                        <option data-countryCode="GT" value="502">Guatemala (+502)</option>
                                        <option data-countryCode="GN" value="224">Guinea (+224)</option>
                                        <option data-countryCode="GW" value="245">Guinea - Bissau (+245)</option>
                                        <option data-countryCode="GY" value="592">Guyana (+592)</option>
                                        <option data-countryCode="HT" value="509">Haiti (+509)</option>
                                        <option data-countryCode="HN" value="504">Honduras (+504)</option>
                                        <option data-countryCode="HK" value="852">Hong Kong (+852)</option>
                                        <option data-countryCode="HU" value="36">Hungary (+36)</option>
                                        <option data-countryCode="IS" value="354">Iceland (+354)</option>
                                        <option data-countryCode="IN" value="91">India (+91)</option>
                                        <option data-countryCode="ID" value="62">Indonesia (+62)</option>
                                        <option data-countryCode="IR" value="98">Iran (+98)</option>
                                        <option data-countryCode="IQ" value="964">Iraq (+964)</option>
                                        <option data-countryCode="IE" value="353">Ireland (+353)</option>
                                        <option data-countryCode="IL" value="972">Israel (+972)</option>
                                        <option data-countryCode="IT" value="39">Italy (+39)</option>
                                        <option data-countryCode="JM" value="1876">Jamaica (+1876)</option>
                                        <option data-countryCode="JP" value="81">Japan (+81)</option>
                                        <option data-countryCode="JO" value="962">Jordan (+962)</option>
                                        <option data-countryCode="KZ" value="7">Kazakhstan (+7)</option>
                                        <option data-countryCode="KE" value="254">Kenya (+254)</option>
                                        <option data-countryCode="KI" value="686">Kiribati (+686)</option>
                                        <option data-countryCode="KP" value="850">Korea North (+850)</option>
                                        <option data-countryCode="KR" value="82">Korea South (+82)</option>
                                        <option data-countryCode="KW" value="965">Kuwait (+965)</option>
                                        <option data-countryCode="KG" value="996">Kyrgyzstan (+996)</option>
                                        <option data-countryCode="LA" value="856">Laos (+856)</option>
                                        <option data-countryCode="LV" value="371">Latvia (+371)</option>
                                        <option data-countryCode="LB" value="961">Lebanon (+961)</option>
                                        <option data-countryCode="LS" value="266">Lesotho (+266)</option>
                                        <option data-countryCode="LR" value="231">Liberia (+231)</option>
                                        <option data-countryCode="LY" value="218">Libya (+218)</option>
                                        <option data-countryCode="LI" value="417">Liechtenstein (+417)</option>
                                        <option data-countryCode="LT" value="370">Lithuania (+370)</option>
                                        <option data-countryCode="LU" value="352">Luxembourg (+352)</option>
                                        <option data-countryCode="MO" value="853">Macao (+853)</option>
                                        <option data-countryCode="MK" value="389">Macedonia (+389)</option>
                                        <option data-countryCode="MG" value="261">Madagascar (+261)</option>
                                        <option data-countryCode="MW" value="265">Malawi (+265)</option>
                                        <option data-countryCode="MY" value="60">Malaysia (+60)</option>
                                        <option data-countryCode="MV" value="960">Maldives (+960)</option>
                                        <option data-countryCode="ML" value="223">Mali (+223)</option>
                                        <option data-countryCode="MT" value="356">Malta (+356)</option>
                                        <option data-countryCode="MH" value="692">Marshall Islands (+692)</option>
                                        <option data-countryCode="MQ" value="596">Martinique (+596)</option>
                                        <option data-countryCode="MR" value="222">Mauritania (+222)</option>
                                        <option data-countryCode="YT" value="269">Mayotte (+269)</option>
                                        <option data-countryCode="MX" value="52">Mexico (+52)</option>
                                        <option data-countryCode="FM" value="691">Micronesia (+691)</option>
                                        <option data-countryCode="MD" value="373">Moldova (+373)</option>
                                        <option data-countryCode="MC" value="377">Monaco (+377)</option>
                                        <option data-countryCode="MN" value="976">Mongolia (+976)</option>
                                        <option data-countryCode="MS" value="1664">Montserrat (+1664)</option>
                                        <option data-countryCode="MA" value="212">Morocco (+212)</option>
                                        <option data-countryCode="MZ" value="258">Mozambique (+258)</option>
                                        <option data-countryCode="MN" value="95">Myanmar (+95)</option>
                                        <option data-countryCode="NA" value="264">Namibia (+264)</option>
                                        <option data-countryCode="NR" value="674">Nauru (+674)</option>
                                        <option data-countryCode="NP" value="977">Nepal (+977)</option>
                                        <option data-countryCode="NL" value="31">Netherlands (+31)</option>
                                        <option data-countryCode="NC" value="687">New Caledonia (+687)</option>
                                        <option data-countryCode="NZ" value="64">New Zealand (+64)</option>
                                        <option data-countryCode="NI" value="505">Nicaragua (+505)</option>
                                        <option data-countryCode="NE" value="227">Niger (+227)</option>
                                        <option data-countryCode="NG" value="234">Nigeria (+234)</option>
                                        <option data-countryCode="NU" value="683">Niue (+683)</option>
                                        <option data-countryCode="NF" value="672">Norfolk Islands (+672)</option>
                                        <option data-countryCode="NP" value="670">Northern Marianas (+670)</option>
                                        <option data-countryCode="NO" value="47">Norway (+47)</option>
                                        <option data-countryCode="OM" value="968">Oman (+968)</option>
                                        <option data-countryCode="PW" value="680">Palau (+680)</option>
                                        <option data-countryCode="PA" value="507">Panama (+507)</option>
                                        <option data-countryCode="PG" value="675">Papua New Guinea (+675)</option>
                                        <option data-countryCode="PY" value="595">Paraguay (+595)</option>
                                        <option data-countryCode="PE" value="51">Peru (+51)</option>
                                        <option data-countryCode="PH" value="63">Philippines (+63)</option>
                                        <option data-countryCode="PL" value="48">Poland (+48)</option>
                                        <option data-countryCode="PT" value="351">Portugal (+351)</option>
                                        <option data-countryCode="PR" value="1787">Puerto Rico (+1787)</option>
                                        <option data-countryCode="QA" value="974">Qatar (+974)</option>
                                        <option data-countryCode="RE" value="262">Reunion (+262)</option>
                                        <option data-countryCode="RO" value="40">Romania (+40)</option>
                                        <option data-countryCode="RU" value="7">Russia (+7)</option>
                                        <option data-countryCode="RW" value="250">Rwanda (+250)</option>
                                        <option data-countryCode="SM" value="378">San Marino (+378)</option>
                                        <option data-countryCode="ST" value="239">Sao Tome &amp; Principe (+239)</option>
                                        <option data-countryCode="SA" value="966">Saudi Arabia (+966)</option>
                                        <option data-countryCode="SN" value="221">Senegal (+221)</option>
                                        <option data-countryCode="CS" value="381">Serbia (+381)</option>
                                        <option data-countryCode="SC" value="248">Seychelles (+248)</option>
                                        <option data-countryCode="SL" value="232">Sierra Leone (+232)</option>
                                        <option data-countryCode="SG" value="65">Singapore (+65)</option>
                                        <option data-countryCode="SK" value="421">Slovak Republic (+421)</option>
                                        <option data-countryCode="SI" value="386">Slovenia (+386)</option>
                                        <option data-countryCode="SB" value="677">Solomon Islands (+677)</option>
                                        <option data-countryCode="SO" value="252">Somalia (+252)</option>
                                        <option data-countryCode="ZA" value="27">South Africa (+27)</option>
                                        <option data-countryCode="ES" value="34">Spain (+34)</option>
                                        <option data-countryCode="LK" value="94">Sri Lanka (+94)</option>
                                        <option data-countryCode="SH" value="290">St. Helena (+290)</option>
                                        <option data-countryCode="KN" value="1869">St. Kitts (+1869)</option>
                                        <option data-countryCode="SC" value="1758">St. Lucia (+1758)</option>
                                        <option data-countryCode="SD" value="249">Sudan (+249)</option>
                                        <option data-countryCode="SR" value="597">Suriname (+597)</option>
                                        <option data-countryCode="SZ" value="268">Swaziland (+268)</option>
                                        <option data-countryCode="SE" value="46">Sweden (+46)</option>
                                        <option data-countryCode="CH" value="41">Switzerland (+41)</option>
                                        <option data-countryCode="SI" value="963">Syria (+963)</option>
                                        <option data-countryCode="TW" value="886">Taiwan (+886)</option>
                                        <option data-countryCode="TJ" value="7">Tajikstan (+7)</option>
                                        <option data-countryCode="TH" value="66">Thailand (+66)</option>
                                        <option data-countryCode="TG" value="228">Togo (+228)</option>
                                        <option data-countryCode="TO" value="676">Tonga (+676)</option>
                                        <option data-countryCode="TT" value="1868">Trinidad &amp; Tobago (+1868)</option>
                                        <option data-countryCode="TN" value="216">Tunisia (+216)</option>
                                        <option data-countryCode="TR" value="90">Turkey (+90)</option>
                                        <option data-countryCode="TM" value="7">Turkmenistan (+7)</option>
                                        <option data-countryCode="TM" value="993">Turkmenistan (+993)</option>
                                        <option data-countryCode="TC" value="1649">Turks &amp; Caicos Islands (+1649)</option>
                                        <option data-countryCode="TV" value="688">Tuvalu (+688)</option>
                                        <option data-countryCode="UG" value="256">Uganda (+256)</option>
                                        <option data-countryCode="GB" value="44">UK (+44)</option>
                                        <option data-countryCode="UA" value="380">Ukraine (+380)</option>
                                        <option data-countryCode="AE" value="971">United Arab Emirates (+971)</option>
                                        <option data-countryCode="UY" value="598">Uruguay (+598)</option>
                                        <option data-countryCode="US" value="1" selected>USA (+1)</option>
                                        <option data-countryCode="UZ" value="7">Uzbekistan (+7)</option>
                                        <option data-countryCode="VU" value="678">Vanuatu (+678)</option>
                                        <option data-countryCode="VA" value="379">Vatican City (+379)</option>
                                        <option data-countryCode="VE" value="58">Venezuela (+58)</option>
                                        <option data-countryCode="VN" value="84">Vietnam (+84)</option>
                                        <option data-countryCode="VG" value="84">Virgin Islands - British (+1284)</option>
                                        <option data-countryCode="VI" value="84">Virgin Islands - US (+1340)</option>
                                        <option data-countryCode="WF" value="681">Wallis &amp; Futuna (+681)</option>
                                        <option data-countryCode="YE" value="969">Yemen (North)(+969)</option>
                                        <option data-countryCode="YE" value="967">Yemen (South)(+967)</option>
                                        <option data-countryCode="ZM" value="260">Zambia (+260)</option>
                                        <option data-countryCode="ZW" value="263">Zimbabwe (+263)</option>
                                    </select>
                                    <input name="phone" type="text" placeholder="Phone" maxlength="10" class="digits error-next required" m value="{{ old('phone', '') }}" maxlength="10">
                                </span>
                                @if ($errors->has('phone'))
                                <span class="help-block help-block-error">{{ $errors->first('phone') }}</span>
                                @endif
                            </div> -->
                            <!--
                            <div class="form-row recaptcha-row">
                                <div class="g-recaptcha" data-sitekey="{{env('GOOGLE_RECAPTCHA_KEY')}}"> </div>
                                @if ($errors->has('g-recaptcha-response'))
                                <span class="help-block help-block-error">Please ensure that you are a human! </span>
                                @endif
                            </div>
                            -->

                            <div class="form-row submit-row">
                                <input name="signup" type="submit" value="Sign up" class="btn btn-primary btn-block">
                            </div>

                            <div class="other-login-way">
                                <h6>Or sign in with:</h6>
                                @if($records['is_google_signin'] == 1)
                                    <a href="{{ SITE_URL }}login/google" class="btn btn-secondary google">
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6.1027 11.4604L5.61537 13.2796L3.83423 13.3173C3.30193 12.33 3 11.2004 3 10C3 8.83923 3.2823 7.7446 3.78269 6.78076H3.78307L5.36879 7.07148L6.06343 8.64768C5.91804 9.07154 5.8388 9.52654 5.8388 10C5.83886 10.5138 5.93193 11.0062 6.1027 11.4604Z" fill="#FBBB00"/>
                                            <path d="M16.8777 8.69238C16.9581 9.11583 17 9.55314 17 10.0001C17 10.5012 16.9473 10.9901 16.8469 11.4616C16.5062 13.0662 15.6158 14.4674 14.3823 15.4589L14.3819 15.4585L12.3846 15.3566L12.1019 13.592C12.9204 13.112 13.56 12.3608 13.897 11.4616H10.1539V8.69238H13.9516H16.8777Z" fill="#518EF8"/>
                                            <path d="M14.3819 15.4585L14.3823 15.4589C13.1827 16.4231 11.6588 17 10 17C7.33423 17 5.01654 15.5101 3.83423 13.3174L6.10269 11.4604C6.69384 13.0381 8.21576 14.1612 10 14.1612C10.7669 14.1612 11.4854 13.9539 12.1019 13.592L14.3819 15.4585Z" fill="#28B446"/>
                                            <path d="M14.468 4.61153L12.2003 6.46806C11.5623 6.06923 10.808 5.83883 9.99997 5.83883C8.17535 5.83883 6.62495 7.01343 6.06342 8.64769L3.78304 6.78077H3.78265C4.94766 4.53461 7.29458 3 9.99997 3C11.6984 3 13.2557 3.60501 14.468 4.61153Z" fill="#F14336"/>
                                        </svg>Continue with Google
                                    </a>
                                @endif
                                @if($records['is_facebook_signin'] == 1)
                                    <a href="{{ SITE_URL }}login/facebook" class="btn facebook">
                                        <svg width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M13.335 17.5V11.695H15.2792L15.57 9.43833H13.335V7.99833C13.335 7.345 13.5167 6.89917 14.4533 6.89917H15.6483V4.88083C15.0698 4.81945 14.4884 4.78969 13.9067 4.79167C12.1842 4.79167 11.005 5.84333 11.005 7.775V9.43833H9.05667V11.695H11.005V17.5H3.83333C3.61232 17.5 3.40036 17.4122 3.24408 17.2559C3.0878 17.0996 3 16.8877 3 16.6667V3.33333C3 3.11232 3.0878 2.90036 3.24408 2.74408C3.40036 2.5878 3.61232 2.5 3.83333 2.5H17.1667C17.3877 2.5 17.5996 2.5878 17.7559 2.74408C17.9122 2.90036 18 3.11232 18 3.33333V16.6667C18 16.8877 17.9122 17.0996 17.7559 17.2559C17.5996 17.4122 17.3877 17.5 17.1667 17.5H13.335Z" fill="white"/>
                                        </svg>Continue with Facebook
                                    </a>
                                @endif
                                @if($records['is_apple_signin'] == 1)
                                    <a href="{{ SITE_URL }}login/apple" class="btn apple">
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M9.68666 6.0185C8.95666 6.0185 7.82666 5.1885 6.63666 5.2185C5.06666 5.2385 3.62666 6.1285 2.81666 7.5385C1.18666 10.3685 2.39666 14.5485 3.98666 16.8485C4.76666 17.9685 5.68666 19.2285 6.90666 19.1885C8.07666 19.1385 8.51666 18.4285 9.93666 18.4285C11.3467 18.4285 11.7467 19.1885 12.9867 19.1585C14.2467 19.1385 15.0467 18.0185 15.8167 16.8885C16.7067 15.5885 17.0767 14.3285 17.0967 14.2585C17.0667 14.2485 14.6467 13.3185 14.6167 10.5185C14.5967 8.1785 16.5267 7.0585 16.6167 7.0085C15.5167 5.3985 13.8267 5.2185 13.2367 5.1785C11.6967 5.0585 10.4067 6.0185 9.68666 6.0185ZM12.2867 3.6585C12.9367 2.8785 13.3667 1.7885 13.2467 0.708496C12.3167 0.748496 11.1967 1.3285 10.5267 2.1085C9.92666 2.7985 9.40666 3.9085 9.54666 4.9685C10.5767 5.0485 11.6367 4.4385 12.2867 3.6585Z" fill="white"/>
                                        </svg>Continue with Apple
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- End Content  -->
        </div>
    </div>
</section>
@stop
