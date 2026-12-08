<div class="enquiry-section"> 
<div class="page-title">
<h2>Quick Enquiry</h2>
</div>
<div class="ctxt">
	<div class="form-content">
		<form method="POST" class="contact_form mb-3" autocomplete="off" id="commonid" action="{{route('contact.send')}}">
			<input type="hidden" name="_token" id="token" value="{{ csrf_token() }}">
			<div class="row">
				<div class="col-sm-6">
					<div class="form-group">
						<input type="text" name="name" id="name" class="form-control" placeholder="Full Name"> <span class="text-danger error-text name_error" id="name_error"></span> </div>
				</div>
				<div class="col-sm-6">
					<div class="form-group">
						<input type="text" name="phone" id="phone" class="form-control" placeholder="Contact"> <span class="text-danger error-text phone_error" id="phone_error"></span> </div>
				</div> 
			</div>
			<div class="row">
				<div class="col-sm-6">
					<div class="form-group">
						<input type="text" name="email" id="email" class="form-control" placeholder="Email"> <span class="text-danger error-text email_error" id="email_error"></span> </div>
				</div>
                <div class="col-sm-6">
					<div class="form-group">
						<input type="text" name="city" id="city" class="form-control" placeholder="City"> <span class="text-danger error-text city_error"></span> </div>
				</div>
			</div>
			<div class="row">
				<div class="col-sm-12">
					<div class="form-group">
						<textarea name="messages" id="messages" rows="2" placeholder="Any Specific Requests ?"></textarea>
					</div>
					<div class="form-group">
						<div class="g-recaptcha" data-callback="recaptchaCallback" data-expired-callback="recaptchaExpired" data-sitekey="{{ config('services.recaptcha.key') ?: env('GOOGLE_RECAPTCHA_KEY') }}"></div> @if ($errors->has('g-recaptcha-response')) <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span> @endif <span class="text-danger error-text g-recaptcha-response_error"> </span> </div>
				</div>
			</div>
			<div class="row">
				<div class="col-sm-12">
					<div class="form-group">
                        <input type="hidden" class="form-control" name="page_url" id="page_url" value="{{url()->current()}}">
                        <button class="btn " id="commonid" type="submit" id="reservationid">Place Your Order</button>
					</div>
				</div>
			</div>
		</form>
	</div>
</div> 
</div>