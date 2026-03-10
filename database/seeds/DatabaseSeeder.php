<?php

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // $this->call(UsersTableSeeder::class);
        DB::table('email_templates')->insert([
            't_email_content' => '<div style="margin:10px 0;padding:0 10px;font-size:13px;background:#efefef">
<table border="0" cellpadding="0" cellspacing="0" style="border-collapse:collapse; width:100%">
	<tbody>
		<tr>
			<td>
			<table align="center" border="0" cellpadding="0" cellspacing="0" style="border-collapse:collapse; margin-top:30px; max-width:640px; width:100%">
				<tbody>
					<tr>
						<td>
						<table border="0" cellpadding="0" cellspacing="0" style="border-collapse:collapse; width:100%">
							<tbody>
								<tr>
									<td><a href="[SITE_URL]" style="font-size:12px;font-family:verdana!important;text-decoration:none;color:#20c0e8;text-decoration:none;color:#20c0e8;text-decoration:none;color:black;display:inline-block" target="_blank"><img src="[SITE_URL]assets/img/logo-main.png" style="height:50px" /></a></td>
								</tr>
							</tbody>
						</table>
						</td>
					</tr>
					<tr>
						<td>
						<p>Hi [USERNAME],</p>

						<p>A request for quote updation has just been received. Please check quotation details&nbsp;below:</p>

						<table border="0" cellpadding="0" cellspacing="0" style="border-collapse:collapse; max-width:640px; width:100%">
							<tbody>
								<tr>
									<td style="width:110px"><strong>Quote Date: </strong></td>
									<td>[ORDER_DATE]</td>
								</tr>
								<tr>
									<td style="width:110px"><strong>Quote ID: </strong></td>
									<td>[QUOTE_ID]</td>
								</tr>
								<tr>
									<td style="width:110px"><strong>Design Name: </strong></td>
									<td>[DESIGN_NAME]</td>
								</tr>
								<tr>
									<td style="width:110px"><strong>PO Number: </strong></td>
									<td>[PO_NUMBER]</td>
								</tr>
								<tr>
									<td style="width:110px"><strong>Design type: </strong></td>
									<td>[DESIGN_TYPE]</td>
								</tr>
								<tr>
									<td style="width:110px"><strong>Turnaround: </strong></td>
									<td>[TURNAROUND]</td>
								</tr>
								<tr>
									<td style="width:110px"><strong>Your Design: </strong></td>
									<td>[YOUR_DESIGN]</td>
								</tr>
								<tr>
									<td style="width:110px"><strong>Company Design: </strong></td>
									<td>[COMPANY_DESIGN]</td>
								</tr>
								<tr>
									<td style="width:110px"><strong>Quote Price: </strong></td>
									<td>[QUOTE_PRICE]</td>
								</tr>
								<tr>
									<td style="width:110px"><strong>Quote Update: </strong></td>
									<td>[QUOTE_UPDATE]</td>
								</tr>
							</tbody>
						</table>

						<p><a href="[ADMIN_ORDER_LINK]" style="background-color:rgb(41,121,251);color:#fff;padding:0px;border:0px;font-size:14px;display:inline-block;margin-top:0px;border-radius:2px;text-decoration:none;width:170px;text-align:center;line-height:32px;line-height:32px" target="_blank">View Quote Detail</a></p>
						</td>
					</tr>
					<tr>
						<td>
						<p>This email was sent from a notification-only address. Please do not reply to this message.</p>
						</td>
					</tr>
				</tbody>
			</table>
			</td>
		</tr>
	</tbody>
</table>
</div>',
            'v_template_title' => 'Quote Updation request has been arrived',
            'v_template_subject' => 'Quotation Updation request received',
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);
    }
}
