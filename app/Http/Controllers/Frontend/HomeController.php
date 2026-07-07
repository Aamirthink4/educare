<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\DailyOffer;
use App\Models\ContactMessage;
use App\Models\Blog;
use App\Models\Counselling;
use App\Models\HeroSection;
use App\Models\ApplyNow;
use App\Models\Service;
use App\Models\ServiceMenu;
use App\Models\StudyAbroadCountry;
use App\Models\Testimonial;
use App\Models\MissionVision;
use App\Models\StudyAbroad;
use App\Models\MbbsCountryFee;
use App\Models\MbbsAdditionalCost;
use App\Models\MbbsIndiaAbroad;
use App\Models\DirectorMessage;
use App\Models\ServiceEnquiry;
use App\Models\MbbsFeeAbroad;
use App\Models\TopUniversityAbroad;
use App\Models\MbbsFeeComparison;
use App\Models\TopUniversityCurrentFee;
use App\Models\TopUniversityAdmissionDetail;
use App\Models\NriQuotaContent;
use App\Models\TopAbroadUniversity;
use App\Models\NriEligibility;
use App\Models\NriDocument;
use App\Models\NriAdmissionStep;
use App\Models\NriSeatState;
use App\Models\MedipediaProcess;
use App\Models\NriConversion;
use App\Models\NriService;
use Illuminate\Http\Request;
use App\Models\EmailOtp;
use App\Mail\SendOtpMail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;


class HomeController extends Controller
{
    public function home()
    {

        $heroSection = HeroSection::latest()->first();
        $about = AboutUs::latest()->first();
        $counselling = Counselling::where('status', 1)
            ->orderBy('step_number', 'asc')
            ->get();
        $studyAbroad = StudyAbroadCountry::where('status', 1)->orderBy('title')->get();
        $services = Service::where('status', 1)->latest()->get();
        $testimonials = Testimonial::where('status', 1)
            ->latest()
            ->get();
        $blogs = Blog::where('status', 1)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        $studyCountries = StudyAbroadCountry::where('status', 1)
            ->orderBy('title')
            ->take(6)
            ->get();



        return view('frontend.home', compact('heroSection', 'about', 'counselling', 'studyAbroad', 'services', 'testimonials', 'blogs', 'studyCountries'));
    }

    public function menu()
    {
        $categories = Category::where('status', 1)->get();
        $menuItems = MenuItem::where('status', 1)->get();

        return view('frontend.home', compact('categories', 'menuItems'));
    }

    public function show($slug)
    {
        $menu = MenuItem::with('galleries')
            ->where('slug', $slug)
            ->firstOrFail();


        $relatedMenus = MenuItem::where('category_id', $menu->category_id)
            ->where('id', '!=', $menu->id)
            ->limit(4)
            ->get();

        return view('frontend.menu.details', compact('menu', 'relatedMenus'));
    }

    public function contact()
    {
        $studyCountries = StudyAbroadCountry::where('status', 1)
            ->orderBy('title')
            ->get();
        return view('frontend.contact', compact('studyCountries'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'country_id' => 'required|exists:study_abroad_countries,id',
            'message' => 'required|string',
        ]);

        ContactMessage::create($data);

        return redirect($request->redirect_to ?? route('contact.show'))
            ->with('success', 'Your message has been sent successfully!');
    }


    public function blogDetails($slug, Request $request)
    {
        $blog = Blog::where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $recentBlogs = Blog::where('status', 1)
            ->where('id', '!=', $blog->id)
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();

        return view('frontend.blog-details', compact('blog', 'recentBlogs'));
    }


    public function counsellingProcess($id)
    {
        $counselling = Counselling::where('status', 1)->findOrFail($id);

        return view('frontend.counselling-process', compact('counselling'));
    }

    public function studyAbroad($id)
    {
        $studyAbroadCountry = StudyAbroadCountry::with([
            'colleges' => function ($q) {
                $q->where('status', 1);
            }
        ])->where('status', 1)->orderBy('title')->findOrFail($id);

        return view(
            'frontend.study-abroad-countries',
            compact('studyAbroadCountry')
        );
    }

    public function serviceMenu()
    {
        $menus = ServiceMenu::where('status', 1)
            ->orderBy('id', 'asc')
            ->get();

        return view('frontend.service-menu', compact('menus'));
    }

    public function serviceDetails($id = null)
    {
        $services = Service::where('status', 1)->get();

        $serviceDetails = $id
            ? Service::where('status', 1)->findOrFail($id)
            : Service::where('status', 1)->firstOrFail();

        return view('frontend.service-details', compact('serviceDetails', 'services'));
    }

    public function storeServiceEnquiry(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'nationality' => 'nullable|string|max:100',
            'service_id' => 'required|exists:services,id',
            'message' => 'nullable|string',
        ]);

        ServiceEnquiry::create($data);

        return back()->with('success', 'Your enquiry has been sent successfully!');
    }


    public function testimonial()
    {
        $testimonials = Testimonial::where('status', 1)
            ->latest()
            ->get();

        return view('frontend.testimonial', compact('testimonials'));
    }
    public function missionVision()
    {
        $missions = MissionVision::where('type', 'mission')
            ->where('status', 1)
            ->latest()
            ->get();

        $visions = MissionVision::where('type', 'vision')
            ->where('status', 1)
            ->latest()
            ->get();

        return view('frontend.mission-vision', compact('missions', 'visions'));
    }

    public function facilities()
    {
        return view('frontend.facilities');
    }

    public function aboutUs()
    {
        $about = AboutUs::where('status', 1)->first();
        $director = DirectorMessage::first();

        return view('frontend.about-us', compact('about', 'director'));
    }
    //     public function missionVision()
    // {
    //     $studyCountries = StudyAbroadCountry::where('status', 1)->orderBy('title')->get();
    //     $services = Service::where('status', 1)->latest()->get();

    //     return view('frontend.mission-vision', compact('studyCountries', 'services'));
    // }

    public function feeStructure()
    {
        $mbbsFeeAbroad = MbbsFeeAbroad::where('status', 1)->first();

        $topUniversities = TopUniversityAbroad::where('status', 1)->get();

        $feeComparisons = MbbsFeeComparison::where('status', 1)->get();

        $currentFees = TopUniversityCurrentFee::where('status', 1)->get();

        $admissionDetails = TopUniversityAdmissionDetail::where('status', 1)->get();

        return view('frontend.fee-structure', compact(
            'mbbsFeeAbroad',
            'topUniversities',
            'feeComparisons',
            'currentFees',
            'admissionDetails'
        ));
    }

    public function abroadQuota()
    {
        $nriQuota = NriQuotaContent::where('status', 1)->get();
        $topUniversities = TopAbroadUniversity::where('status', 1)->get();
        $eligibilities = NriEligibility::where('status', 1)->get();
        $documents = NriDocument::where('status', 1)->get();
        $admissionSteps = NriAdmissionStep::where('status', 1)->get();
        $seatStates = NriSeatState::where('status', 1)->get();
        $medipediaProcesses = MedipediaProcess::where('status', 1)->get();
        $nriConversions = NriConversion::where('status', 1)->get();
        $nriServices = NriService::where('status', 1)->get();

        return view(
            'frontend.abroad-quota',
            compact(
                'nriQuota',
                'topUniversities',
                'eligibilities',
                'documents',
                'admissionSteps',
                'seatStates',
                'medipediaProcesses',
                'nriConversions',
                'nriServices'
            )
        );
    }

    public function studyAbroadPage()
    {
        $studyCountries = StudyAbroadCountry::where('status', 1)->orderBy('title')->get();
        $services = Service::where('status', 1)->latest()->get();

        $countryFees = MbbsCountryFee::where('status', 1)->get();
        $additionalCosts = MbbsAdditionalCost::where('status', 1)->get();
        $indiaAbroad = MbbsIndiaAbroad::where('status', 1)->get();

        $studyAbroad = StudyAbroad::where('status', 1)->first();

        return view('frontend.study-abroad', compact(
            'studyCountries',
            'services',
            'countryFees',
            'additionalCosts',
            'indiaAbroad',
            'studyAbroad'
        ));
    }

    public function applyNow(Request $request)
    {
        $data = $request->all();

        /* Save Subjects */
        if ($request->has('subjects')) {
            $data['subjects'] = implode(',', $request->subjects);
        }

        /* File Uploads */
        $fileFields = [
            'photo',
            'signature',
            'thumb',
            'class10_certificate',
            'category_certificate',
            'pwd_certificate',
            'neet_certificate'
        ];

        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)
                    ->store('apply_now', 'public');
            }
        }

        ApplyNow::create($data);

        return redirect()->back()->with('success', 'Application Submitted Successfully!');
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $otp = rand(100000, 999999);

        EmailOtp::updateOrCreate(
            ['email' => $request->email],
            [
                'otp' => $otp,
                'expires_at' => Carbon::now()->addSeconds(60)
            ]
        );

        Mail::to($request->email)->send(new SendOtpMail($otp));

        return response()->json([
            'success' => true,
            'message' => 'OTP sent successfully',
            'expires_in' => 60
        ]);
    }


    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp'   => 'required|digits:6'
        ]);

        $record = EmailOtp::where('email', $request->email)
            ->where('otp', $request->otp)
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if (!$record) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or Expired OTP'
            ]);
        }

        // ✅ Delete OTP after successful verification
        $record->delete();

        return response()->json([
            'success' => true,
            'message' => 'Email verified successfully'
        ]);
    }
}
