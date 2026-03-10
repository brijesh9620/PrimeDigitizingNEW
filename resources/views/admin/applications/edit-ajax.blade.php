

<div class="table-responsive mb-4">
    <form  action="{{action('Admin\OrderApplicationsController@anyEdit',array('id' => $id))}}" class="form-horizontal" id="frmEdit" method="POST">
        <input type="hidden" value="{{ action('Admin\OrderApplicationsController@getIndex') }}" name="redirect_url" id="redirect_url">
        <div class="form-group">
            <label for="inputAddress">Name <span class="text-danger"> *</span></label>
            <input type="text" class="form-control required" name="applicationname" id="applicationname" placeholder="Application Name" value="{{ old('applicationname', empty($record) ? '' : $record->name) }}">
            @if ($errors->has('applicationname'))
            <span class="help-block help-block-error" >{{ $errors->first('applicationname') }}</span>
            @endif 
        </div>

        <div class="form-group">
            <label for="type">Type <span class="text-danger"> *</span></label>
            <select class="form-control form-filter input-sm required selectpicker" id="type" name="type"  placeholder="Type">
                <option value="">Select</option>
                <option value="Embroidery" @if(old('type', empty($record))) " "; @else @if($record->type == 'Embroidery') selected="selected"; @endif @endif>Embroidery</option>
                <option value="VectorArt" @if(old('type', empty($record))) " "; @else @if($record->type == 'VectorArt') selected="selected"; @endif @endif>VectorArt</option>
            </select>
            @if ($errors->has('type'))
            <span class="help-block help-block-error" >{{ $errors->first('type') }}</span>
            @endif  
        </div>

        <!-- <div class="form-group">
            <label for="inputAddress">Sequence No. <span class="text-danger"> *</span></label>
            <input type="text" class="form-control form-control-sm required" name="sequence_no" id="sequence_no" placeholder="Sequence No." value="{{ old('sequence_no', empty($record) ? '' : $record->sequence_no) }}" />
            @if ($errors->has('sequence_no'))
            <span class="help-block help-block-error" >{{ $errors->first('sequence_no') }}</span>
            @endif 
        </div> -->

        <div class="form-group sequence_div {{ ($record->type == 'Embroidery') ? ' ' : 'hide'  }} user-type-dropdown" id="sequence_div">
            <label for="type">Sequence No. <span class="text-danger"> *</span></label>
            <select class="form-control form-control-sm {{ ($record->type == 'Embroidery') ? 'required' : ''  }} selectpicker" id="sequence_no" name="sequence_no"  placeholder="Type">
                <option value="">Select</option>
                @if($application_count > 0)
                @for ($i = 0; $i < $application_count; $i++)
                <option value="{{$i + 1 }}" @if(old('sequence_no', empty($record))) " "; @else @if($record->sequence_no == ($i + 1)) selected="selected"; @endif @endif>{{$i + 1 }}</option>
                @endfor
                @endif
            </select>
            @if ($errors->has('sequence_no'))
            <span class="help-block help-block-error" >{{ $errors->first('sequence_no') }}</span>
            @endif  
        </div>

        <div class="form-group">
            <label for="inputAddress">Image (32x32)</label>
            <div class="form-group file-edit-input-button">
                <button class="btn btn-outline-primary" type="button" id="image_edit_upload_btn" data-key="1">Select Image</button>
                <input name="v_image[]" id="v_edit_image_1" type="file" class="hide v_edit_image" multiple="" />
                <?php
                if (isset($record->v_image) && $record->v_image != '') {
                    $v_image = json_decode($record->v_image);
                    if (json_last_error() !== 0) {
                        $v_image[] = $record->v_image;
                    }
                }
                ?>
                <div id="v_edit_image_preview">
                @if(isset($v_image) && !empty($v_image))
                    @foreach($v_image as $index => $image)
                        @if(Storage::disk('s3')->exists(APPLICATION_PATH . '/' . $image))
                            <?php
                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($image,'application');
                                $file_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                                $fileName = $record->name . '_' . ($index + 1).'.'.$file_ext;
                            ?>
                            <div class="att-img-preview margin-top-5"><img src="{{$generate_url}}" style="display: inline-block; max-height: 100px; margin-top: 10px;  margin-left: 10px;"><span class="attach-img-name ml-1">{{$fileName}}</span><a href="javascript:void(0);" class="remove_sample ml-4" id="{{($index + 1)}}" data-fileid="{{($index + 1)}}" rel="{{$index}}" data-type="simple" data-id="{{$id}}" data-href="{{ ADMIN_URL }}order-application/remove-upload-image"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4.82166L10.125 0.696655L11.3033 1.87499L7.17834 5.99999L11.3033 10.125L10.125 11.3033L6 7.17832L1.875 11.3033L0.696671 10.125L4.82167 5.99999L0.696671 1.87499L1.875 0.696655L6 4.82166Z" fill="#151515"/></svg></a></div>
                        @endif
                    @endforeach
                @endif
                </div>
            </div>
            @if ($errors->has('v_image'))
            <span class="help-block help-block-error" >{{ $errors->first('v_image') }}</span>
            @endif 
        </div>

        <div class="form-group">
            <label for="inputAddress">Active Image (32x32)</label>
            <div class="form-group file-edit-active-input-button">
                <button class="btn btn-outline-primary" type="button" id="image_active_edit_upload_btn" data-key="1">Select Image</button>
                <input name="v_active_image[]" id="v_edit_active_image_1" type="file" class="hide v_edit_active_image" multiple="" />
                <?php
                if (isset($record->v_active_image) && $record->v_active_image != '') {
                    $v_active_image = json_decode($record->v_active_image);
                    if (json_last_error() !== 0) {
                        $v_active_image[] = $record->v_active_image;
                    }
                }
                ?>
                <div id="v_active_edit_image_preview">
                @if(isset($v_active_image) && !empty($v_active_image))
                    @foreach($v_active_image as $index1 => $image)
                        @if(Storage::disk('s3')->exists(APPLICATION_PATH . '/' . $image))
                            <?php
                                $generate_url = \App\Http\Controllers\AuthenticateController::getURI($image,'application');
                                $file_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
                                $fileName = $record->name . '_active_' . ($index1 + 1).'.'.$file_ext;
                            ?>
                            <div class="att-img-preview margin-top-5"><img src="{{$generate_url}}" style="background-color: #000; display: inline-block; max-height: 100px; margin-top: 10px;  margin-left: 10px;"><span class="attach-img-name ml-1">{{$fileName}}</span><a href="javascript:void(0);" class="remove_sample ml-4" id="{{($index1 + 1)}}" data-fileid="{{($index1 + 1)}}" rel="{{$index1}}" data-type="active" data-id="{{$id}}" data-href="{{ ADMIN_URL }}order-application/remove-upload-image"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4.82166L10.125 0.696655L11.3033 1.87499L7.17834 5.99999L11.3033 10.125L10.125 11.3033L6 7.17832L1.875 11.3033L0.696671 10.125L4.82167 5.99999L0.696671 1.87499L1.875 0.696655L6 4.82166Z" fill="#151515"/></svg></a></div>
                            <input type='hidden' name='v_image_added[]' value='{{$image}}' />
                        @endif
                    @endforeach
                @endif
                </div>
            </div>
            @if ($errors->has('v_active_image'))
            <span class="help-block help-block-error" >{{ $errors->first('v_active_image') }}</span>
            @endif 
        </div>

        <div class="form-group">
            <label for="inputState">Status <span class="text-danger"> *</span></label>
            <div class="form-group">
                <label class="switch s-icons s-outline s-outline-primary mr-2 ">
                    <input type="checkbox" name="is_active" class="customer_sew_out switch" id="is_active" @if(old('e_status', empty($record))) " "; @else @if($record->is_active == '1') checked="checked"; @endif @endif>
                    <span class="slider"></span>
                </label>
            </div>
            @if ($errors->has('is_active'))
            <span class="help-block help-block-error" >{{ $errors->first('is_active') }}</span>
            @endif  
        </div>
        <button type="submit" class="btn btn-primary mt-3"><div class="spinner-add-edit-form spinner-border text-white mr-2 align-self-center loader-sm " style="width:1rem;height:1rem"></div>Save</button>
        <button type="button" class="btn btn-outline-danger mt-3" id="reset_form">Cancel</button>
    </form>
</div>
<script src="{{ADMIN_ASSET_URL}}assets/js/form_edit.js"></script>