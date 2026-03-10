<div id="monthlyCanceledModal" class="modal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="delete-message text-center">
                <div class="card-header header-elements-inline">
                    <h6 class="card-title">Auto Payment Canceled!</h6>
                </div>
                <div class="modal-body pt-2">
                    <p>You can not place order because, your auto payment enrollment has been canceled, so you have to complete your order's payment first.
                    </p>
                </div>
                <div class="footer-section pb-2">
                    <?php
                    $last_url = str_replace(url('/'), '', url()->previous());
                    $prev = url()->current();
                    ?>
                    @if(Str::contains($prev, ['place-order', 'vector-art-place-order']))
                        <a href="{{ SITE_URL.'dashboard'}}" class="btn btn-outline-danger">Close</a>
                    @else
                        <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Close</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>