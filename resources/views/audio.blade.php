@extends('layouts.default')
@section('content')
<div class="pricing-page">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>Simple Recorder.js demo</h1>
                <div id="controls">
                    <button id="recordButton">Record</button>
                    <button id="pauseButton" disabled>Pause</button>
                    <button id="stopButton" disabled>Stop</button>
                </div>
                <div id="formats">Format: start recording to see sample rate</div>
                <p><strong>Recordings:</strong></p>
                <ol id="recordingsList"></ol>
                <!-- inserting these scripts at the end to be able to use all the elements in the DOM -->
                <script src="<?php echo FRONT_ASSET_URL ?>js/audio-js/app.js"></script>
                <script src="<?php echo FRONT_ASSET_URL ?>js/audio-js/recorder.js"></script>
            </div>
        </div>
    </div>
</div>
@stop