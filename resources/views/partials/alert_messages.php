<div class="row">
    <div class="col-md-12">
        <?php if (Session::has('order_payment_success')): ?>
            
            <!-- Success notification -->
            <script type="text/javascript">
            var popupId = '<?php echo uniqid() ?>';
            if(!sessionStorage.getItem('shown-' + popupId)) {
                new Noty({
                    text: '<?php echo Session::get('order_payment_success') ?>',
                    type: 'success',
                    timeout: 10000
                }).show();
            }
            sessionStorage.setItem('shown-' + popupId, '1');
            </script>
            <!-- End Success notification -->
            <?php
        endif;
        if (Session::has('order_general_error')):
            ?>
            <!-- Error notification -->
            <script type="text/javascript">
            var popupId = '<?php echo uniqid() ?>';
            if(!sessionStorage.getItem('shown-' + popupId)) {
                new Noty({
                    text: '<?php echo Session::get('order_general_error') ?>',
                    type: 'error',
                    timeout: 10000
                }).show();
            }
            sessionStorage.setItem('shown-' + popupId, '1');
            </script>
            <!-- End Error notification -->
            <?php
        endif;
        if (Session::has('sample_download_error')):
            ?>
            <!-- Error notification -->
            <script type="text/javascript">
            var popupId = '<?php echo uniqid() ?>';
            if(!sessionStorage.getItem('shown-' + popupId)) {
                new Noty({
                    text: '<?php echo Session::get('sample_download_error') ?>',
                    type: 'error',
                    timeout: 10000
                }).show();
            }
            sessionStorage.setItem('shown-' + popupId, '1');
            </script>
            <!-- End Error notification -->
            <?php
        endif;
        if (Session::has('order_place_success')):
            ?>
            <!-- Success notification -->
            <script type="text/javascript">
            var popupId = '<?php echo uniqid() ?>';
            if(!sessionStorage.getItem('shown-' + popupId)) {
                new Noty({
                    text: '<?php echo Session::get('order_place_success') ?>',
                    type: 'success',
                    timeout: 10000
                }).show();
            }
            sessionStorage.setItem('shown-' + popupId, '1');
            </script>
            <!-- End Success notification -->
            <?php
        endif;

        if (Session::has('order_quote_success')):
            ?>
            <!-- Success notification -->
            <script type="text/javascript">
            var popupId = '<?php echo uniqid() ?>';
            if(!sessionStorage.getItem('shown-' + popupId)) {
                new Noty({
                    text: '<?php echo Session::get('order_quote_success') ?>',
                    type: 'success',
                    timeout: 10000
                }).show();
            }
            sessionStorage.setItem('shown-' + popupId, '1');
            </script>
            <!-- End Success notification -->
            <?php
        endif;

        if (Session::has('order_reopen_success')):
            ?>
            <!-- Success notification -->
            <script type="text/javascript">
            var popupId = '<?php echo uniqid() ?>';
            if(!sessionStorage.getItem('shown-' + popupId)) {
                new Noty({
                    text: '<?php echo Session::get('order_reopen_success') ?>',
                    type: 'success',
                    timeout: 10000
                }).show();
            }
            sessionStorage.setItem('shown-' + popupId, '1');
            </script>
            <!-- End Success notification -->
            <?php
        endif;
        
        if (Session::has('error_message')):
            ?>
            <script type="text/javascript">
            var popupId = '<?php echo uniqid() ?>';
            if(!sessionStorage.getItem('shown-' + popupId)) {
                new Noty({
                    text: '<?php echo Session::get('error_message') ?>',
                    type: 'error',
                    timeout: 10000
                }).show();
            }
            sessionStorage.setItem('shown-' + popupId, '1');
            </script>
        <?php
        endif;

        if (Session::has('success_message')):
            ?>
            <script type="text/javascript">
            var popupId = '<?php echo uniqid() ?>';
            if(!sessionStorage.getItem('shown-' + popupId)) {
                new Noty({
                    text: '<?php echo Session::get('success_message') ?>',
                    type: 'success',
                    timeout: 10000
                }).show();
            }
            sessionStorage.setItem('shown-' + popupId, '1');
            </script>
        <?php
        endif; 

        if (Session::has('account_error_message')):
            ?>
            <script type="text/javascript">
            var popupId = '<?php echo uniqid() ?>';
            if(!sessionStorage.getItem('shown-' + popupId)) {
                new Noty({
                    text: '<?php echo Session::get('account_error_message') ?>',
                    type: 'error',
                    timeout: 10000
                }).show();
            }
            sessionStorage.setItem('shown-' + popupId, '1');
            </script>
        <?php
        endif;

        if (Session::has('account_success_message')):
            ?>
            <script type="text/javascript">
            var popupId = '<?php echo uniqid() ?>';
            if(!sessionStorage.getItem('shown-' + popupId)) {
                new Noty({
                    text: '<?php echo Session::get('account_success_message') ?>',
                    type: 'success',
                    timeout: 10000
                }).show();
            }
            sessionStorage.setItem('shown-' + popupId, '1');
            </script>
        <?php
        endif;

        if (Session::has('account_warning_message')):
            ?>
            <script type="text/javascript">
            var popupId = '<?php echo uniqid() ?>';
            if(!sessionStorage.getItem('shown-' + popupId)) {
                new Noty({
                    text: '<?php echo Session::get('account_warning_message') ?>',
                    type: 'info',
                    timeout: 10000
                }).show();
            }
            sessionStorage.setItem('shown-' + popupId, '1');
            </script>
        <?php
        endif;
        ?>

    </div>
</div>