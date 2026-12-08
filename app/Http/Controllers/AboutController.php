<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Cms;
use App\Mail\ConfirmMail;
use App\Mail\ContactMail;
use App\Mail\WholesaleMail;
use App\Models\Contant;
use App\Models\General;
use Illuminate\Http\Request;
use App\Models\Gallery;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use App\Rules\ReCaptcha;
use App\Support\SafeEnquiry;
use Illuminate\Support\Facades\Validator;
use App\Models\ContactEnquiry;
use App\Models\WholesaleEnquiry;
class AboutController extends Controller
{
function aboutus($id=null){
$info = Cms::where('slug_url', $id)->first();
$mission = Contant::where('title', 8)->first();
$vision = Contant::where('title', 9)->first();
$owner = Contant::where('title', 12)->first();
$whywood = Contant::where('title', 6)->first();
if(is_null($info)){ abort(404); } else {
return view('frontend.about-us',compact('info','mission','vision','owner','whywood'));	
}
} 

function ContactUs(){
$contant = Contant::where('title', 4)->first();       
$general = General::where('id',1)->first();
return view('frontend.contact-us',compact('general','contant'));	
}

function artisansprocess(){
$contant = Contant::where('title', 14)->first();       
return view('frontend.the-artisans-process',compact('contant'));	
}

function orderwithuthsavi(){
$contant = Contant::where('title', 15)->first();       
return view('frontend.order-with-uthsavi',compact('contant'));	
}

function ourworkshop(){
$contant = Contant::where('title', 16)->first();       
return view('frontend.our-workshop',compact('contant'));	
}

function wholesaleexport(){
$contant = Contant::where('title', 17)->first();       
return view('frontend.wholesale-export',compact('contant'));	
}
  
  
  


public function sendcontact(Request $request)
{
    // ---------- 0) Bot traps of the Next.js forms (POST /api/contact only; the old Blade forms don't send these) ----------
    if ($request->is('api/*')) {
        // Honeypot: a field hidden from people. Only bots fill it in.
        if (trim((string) $request->input('hp_company', '')) !== '') {
            $this->logBlockedEnquiry($request, 'honeypot');
            $msg = 'Sorry, your enquiry could not be sent. Please try again, or email us at uthsavifurniture@gmail.com.';
            return response()->json(['status' => 0, 'msg' => $msg]);
        }
        // Time check: seconds between the form appearing and the submit. A person needs more than 3.
        $seconds = $request->input('fill_seconds');
        if (!is_numeric($seconds) || (float) $seconds < 3) {
            $this->logBlockedEnquiry($request, 'too-fast:' . (is_numeric($seconds) ? $seconds : 'missing'));
            $msg = 'That was very quick! Please check your details and submit again.';
            return response()->json(['status' => 0, 'msg' => $msg]);
        }
    }

    // ---------- 1) Spam filter: never silent, always a visible message + blocked log ----------
    // Checked in every text field a visitor types into, not only the message.
    $fields = ['messages' => 'message', 'name' => 'name', 'city' => 'city'];

    $linkTokens = ['http://', 'https://', 'www.', 'bit.ly', 'tinyurl', 'href=', '<a', '</a>', '<script', 'iframe'];
    $spamWords  = ['casino', 'viagra', 'crypto', 'bitcoin', 'forex', 'loan', 'backlink', 'hack', 'hacker', 'telegram', 'porn', 'sex'];

    $blockedBy    = null;
    $blockedField = null;
    $userMsg      = null;
    foreach ($fields as $field => $label) {
        $text = (string) $request->input($field, '');
        if ($text === '') {
            continue;
        }
        foreach ($linkTokens as $token) {
            if (stripos($text, $token) !== false) {
                $blockedBy = $token;
                $userMsg   = 'Please remove website links or HTML code from your ' . $label . ' and submit again.';
                break;
            }
        }
        if (!$blockedBy && preg_match('/[a-z0-9-]+\.(ru|xyz)\b/i', $text, $m)) {
            $blockedBy = $m[0];
            $userMsg   = 'Please remove website links from your ' . $label . ' and submit again.';
        }
        if (!$blockedBy) {
            foreach ($spamWords as $word) {
                // whole words only ("Essex" or "hackberry" are NOT blocked)
                if (preg_match('/(?<![\p{L}\p{N}])' . preg_quote($word, '/') . '(?![\p{L}\p{N}])/iu', $text)) {
                    $blockedBy = $word;
                    $userMsg   = 'Your ' . $label . ' contains the word "' . $word . '", which our spam filter blocks. Please rephrase it and submit again.';
                    break;
                }
            }
        }
        if ($blockedBy) {
            $blockedField = $field;
            break;
        }
    }
    if ($blockedBy) {
        $this->logBlockedEnquiry($request, $blockedField . ':' . $blockedBy);
        return response()->json([
            'status' => 0,
            'msg'    => $userMsg,
            'error'  => [$blockedField => [$userMsg]],
        ]);
    }

    // ---------- 2) Validation: only name, email and the captcha are required ----------
    $validator = Validator::make($request->all(), [
        // 2026-12-08: length limits, so nobody can fill the database and the mails with huge texts
        'name'                 => 'required|string|max:100',
        'email'                => 'required|email|max:191',
        'phone'                => 'nullable|string|max:60',
        'city'                 => 'nullable|string|max:100',
        'messages'             => 'nullable|string|max:5000',
        'page_url'             => 'nullable|string|max:500',
        'g-recaptcha-response' => ['required', new ReCaptcha],
    ], [
        'name.required'                 => 'Please enter your name.',
        'email.required'                => 'Please enter your email address.',
        'email.email'                   => 'Please enter a valid email address (for example name@example.com).',
        'phone.max'                     => 'Please enter a shorter phone number (max 60 characters).',
        'name.max'                      => 'Please enter a shorter name (max 100 characters).',
        'city.max'                      => 'Please enter a shorter city name (max 100 characters).',
        'messages.max'                  => 'Please shorten your message (max 5000 characters).',
        'g-recaptcha-response.required' => 'Please tick the "I am not a robot" box and submit again.',
    ]);

    if (!$validator->passes()) {
        return response()->json([
            'status' => 0,
            'msg'    => 'Please check the highlighted fields and submit again.',
            'error'  => $validator->errors()->toArray(),
        ]);
    }

    // ---------- 2b) Same enquiry again within 10 minutes (double click, refresh, a bot repeating itself) ----------
    // Not saved or mailed a second time; the visitor still sees the thank-you message.
    $dupKey = 'enquiry-dup:' . sha1(mb_strtolower(trim((string) $request->email)) . '|' . trim(preg_replace('/\s+/u', ' ', (string) $request->messages)));
    if (!Cache::add($dupKey, 1, now()->addMinutes(10))) {
        $this->logBlockedEnquiry($request, 'duplicate');
        return response()->json([
            'status' => 1,
            'msg'    => 'Thank you! Your enquiry has been received. We will get back to you soon.',
        ]);
    }

    // ---------- 3) Fail-safe save (never loses the enquiry) ----------
    $data = SafeEnquiry::stripSecrets($request->only(['name', 'email', 'phone', 'city', 'messages', 'page_url']));
    $enquiry   = SafeEnquiry::create(ContactEnquiry::class, $data);
    $enquiryId = $enquiry ? $enquiry->getKey() : 'not-saved(see enquiry-failsafe.log)';

    // ---------- 4) Mails: each one separately, failures logged with the enquiry ID ----------
    $general = null;
    try {
        $general = General::where('id', 1)->first();
    } catch (\Throwable $e) {
        \Log::error('Contact enquiry #' . $enquiryId . ': could not read admin settings: ' . $e->getMessage());
    }

    $array = [
        'name'     => $request->name,
        'email'    => $request->email,
        'phone'    => $request->phone,
        'city'     => $request->city,
        'messages' => $request->messages,
        'page_url' => $request->page_url,
        'title'    => $general->title ?? config('app.name'),
        'aemail'   => $general->email ?? config('mail.from.address'),
        'aphone'   => $general->phone ?? '',
        'weburl'   => $general->weburl ?? config('app.url'),
        'subject'  => 'New Contact Enquiry',
    ];

    $mailErrors = [];
    try {
        if (empty($array['aemail'])) {
        throw new \Exception('Admin email not configured.');
        }
        Mail::to($array['aemail'])->send(new ContactMail($array));
        } catch (\Throwable $e) {
        $mailErrors[] = 'Admin mail: ' . $e->getMessage();
        \Log::error('Contact enquiry #' . $enquiryId . ': admin mail failed: ' . $e->getMessage());
        }

    try {
        Mail::to($array['email'])->send(new ConfirmMail($array));
    } catch (\Throwable $e) {
        $mailErrors[] = 'Confirmation mail: ' . $e->getMessage();
        \Log::error('Contact enquiry #' . $enquiryId . ': customer confirmation mail failed: ' . $e->getMessage());
    }

    // Optional "mail_error" column (only used if it exists)
    if ($enquiry && $mailErrors) {
        try {
            if (\Schema::hasColumn($enquiry->getTable(), 'mail_error')) {
                $enquiry->forceFill(['mail_error' => mb_substr(implode(' | ', $mailErrors), 0, 1000)])->saveQuietly();
            }
        } catch (\Throwable $e) {
            \Log::warning('Contact enquiry #' . $enquiryId . ': could not store mail_error: ' . $e->getMessage());
        }
    }

    return response()->json([
        'status' => 1,
        'msg'    => 'Thank you! Your enquiry has been received. We will get back to you soon.',
    ]);
}

/** One line per stopped enquiry in storage/logs/enquiry-blocked.log, so nothing disappears without a trace. */
private function logBlockedEnquiry(Request $request, string $matched): void
{
    try {
        $line = json_encode([
            'blocked_at_utc' => now()->toDateTimeString(),
            'matched'        => $matched,
            'ip'             => $request->ip(),
            'data'           => SafeEnquiry::stripSecrets($request->all()),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PARTIAL_OUTPUT_ON_ERROR);
        @file_put_contents(storage_path('logs/enquiry-blocked.log'), $line . PHP_EOL, FILE_APPEND | LOCK_EX);
    } catch (\Throwable $e) {
        \Log::warning('Enquiry blocked-log write failed: ' . $e->getMessage());
    }
}

}
