<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContentSetup;
use Artisan;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\URL;
use Str;

class ContentSetupController extends Controller
{
    public function home()
    {
        $home = ContentSetup::where('menu_name', 'home')->first();
        return view('backend.setup_contents.home.index', compact('home'));
    }

    public function home_store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'images' => 'nullable|string',
        ]);

        $homedata = ContentSetup::where('menu_name', 'home')->first();

        if ($homedata) {

            $homedata->title = $request->title;
            $homedata->images = $request->images;
            $homedata->save();

            flash(translate('Home page content updated successfully'))->success();
        } else {

            $home = new ContentSetup();
            $home->menu_name = 'home';
            $home->title = $request->title;
            $home->images = $request->images;
            $home->save();

            flash(translate('Home page content added successfully'))->success();
        }

        return redirect()->back();
    }


    public function pop_up()
    {
        $pop_up = ContentSetup::where('menu_name', 'pop_up')->first();
        return view('backend.setup_contents.pop_up.index', compact('pop_up'));
    }

    public function pop_up_store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'images' => 'nullable|string',
        ]);

        $pop_updata = ContentSetup::where('menu_name', 'pop_up')->first();

        if ($pop_updata) {

            $pop_updata->title = $request->title;
            $pop_updata->description = $request->description;
            $pop_updata->images = $request->images;
            $pop_updata->save();

            flash(translate('Pop Up section content updated successfully'))->success();
        } else {

            $pop_up = new ContentSetup();
            $pop_up->menu_name = 'pop_up';
            $pop_up->title = $request->title;
            $pop_up->description = $request->description;
            $pop_up->images = $request->images;
            $pop_up->save();

            flash(translate('Pop Up section content added successfully'))->success();
        }

        return redirect()->back();
    }

    public function toggle()
    {
        $toggle = ContentSetup::where('menu_name', 'toggle')->first();
        return view('backend.setup_contents.toggle.index', compact('toggle'));
    }

    public function toggle_store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'images' => 'nullable|string',
        ]);

        $toggledata = ContentSetup::where('menu_name', 'toggle')->first();

        if ($toggledata) {

            $toggledata->title = $request->title;
            $toggledata->description = $request->description;
            $toggledata->images = $request->images;
            $toggledata->save();

            flash(translate('Pop Up section content updated successfully'))->success();
        } else {

            $toggle = new ContentSetup();
            $toggle->menu_name = 'toggle';
            $toggle->title = $request->title;
            $toggle->description = $request->description;
            $toggle->images = $request->images;
            $toggle->save();

            flash(translate('Pop Up section content added successfully'))->success();
        }

        return redirect()->back();
    }


    public function about()
    {
        $about = ContentSetup::where('menu_name', 'about')->first();
        return view('backend.setup_contents.about.index', compact('about'));
    }

    public function about_store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'images' => 'nullable|string',
            'video_links' => 'nullable|array',
            'video_links.*' => 'nullable|url',
        ]);

        $aboutdata = ContentSetup::where('menu_name', 'about')->first();

        if ($aboutdata) {

            $aboutdata->title = $request->title;
            $aboutdata->description = $request->description;
            $aboutdata->images = $request->images;
            $aboutdata->video_links = json_encode($request->video_links);
            $aboutdata->save();

            flash(translate('About page content updated successfully'))->success();
        } else {

            $about = new ContentSetup();
            $about->menu_name = 'about';
            $about->title = $request->title;
            $about->description = $request->description;
            $about->images = $request->images;
            $about->video_links = json_encode($request->video_links);
            $about->save();

            flash(translate('About page content added successfully'))->success();
        }

        return redirect()->back();
    }



    public function about_app()
    {
        $about_app = ContentSetup::where('menu_name', 'about_app')->first();
        return view('backend.setup_contents.about_app.index', compact('about_app'));
    }

    public function about_app_store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'images' => 'nullable|string',
            'video_links' => 'nullable|array',
            'video_links.*' => 'nullable|url',
        ]);

        $about_app_data = ContentSetup::where('menu_name', 'about_app')->first();

        if ($about_app_data) {

            $about_app_data->title = $request->title;
            $about_app_data->description = $request->description;
            $about_app_data->images = $request->images;
            $about_app_data->video_links = json_encode($request->video_links);
            $about_app_data->save();

            flash(translate('About App page content updated successfully'))->success();
        } else {

            $about_app = new ContentSetup();
            $about_app->menu_name = 'about_app';
            $about_app->title = $request->title;
            $about_app->description = $request->description;
            $about_app->images = $request->images;
            $about_app->video_links = json_encode($request->video_links);
            $about_app->save();

            flash(translate('About App page content added successfully'))->success();
        }

        return redirect()->back();
    }




    public function user_guide()
    {
        $user_guide = ContentSetup::where('menu_name', 'user_guide')->first();
        return view('backend.setup_contents.user_guide.index', compact('user_guide'));
    }

    public function user_guide_store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'images' => 'nullable|string',
            'video_links' => 'nullable|array',
            'video_links.*' => 'nullable|url',
        ]);

        $user_guide_data = ContentSetup::where('menu_name', 'user_guide')->first();

        if ($user_guide_data) {

            $user_guide_data->title = $request->title;
            $user_guide_data->description = $request->description;
            $user_guide_data->images = $request->images;
            $user_guide_data->video_links = json_encode($request->video_links);
            $user_guide_data->save();

            flash(translate('User Guide page content updated successfully'))->success();
        } else {

            $user_guide = new ContentSetup();
            $user_guide->menu_name = 'user_guide';
            $user_guide->title = $request->title;
            $user_guide->description = $request->description;
            $user_guide->images = $request->images;
            $user_guide->video_links = json_encode($request->video_links);
            $user_guide->save();

            flash(translate('User Guide page content added successfully'))->success();
        }

        return redirect()->back();
    }


    public function special_alerts()
    {
        $special_alerts = ContentSetup::where('menu_name', 'special_alerts')->first();
        return view('backend.setup_contents.special_alerts.index', compact('special_alerts'));
    }

    public function special_alerts_store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'images' => 'nullable|string',
            'video_links' => 'nullable|array',
            'video_links.*' => 'nullable|url',
        ]);

        $special_alerts_data = ContentSetup::where('menu_name', 'special_alerts')->first();

        if ($special_alerts_data) {

            $special_alerts_data->title = $request->title;
            $special_alerts_data->description = $request->description;
            $special_alerts_data->images = $request->images;
            $special_alerts_data->video_links = json_encode($request->video_links);
            $special_alerts_data->save();

            flash(translate('Special Alerts page content updated successfully'))->success();
        } else {

            $special_alerts = new ContentSetup();
            $special_alerts->menu_name = 'special_alerts';
            $special_alerts->title = $request->title;
            $special_alerts->description = $request->description;
            $special_alerts->images = $request->images;
            $special_alerts->video_links = json_encode($request->video_links);
            $special_alerts->save();

            flash(translate('Special Alerts page content added successfully'))->success();
        }

        return redirect()->back();
    }


    public function gender_based_violence()
    {
        $gender_based_violence = ContentSetup::where('menu_name', 'gender_based_violence')->first();
        return view('backend.setup_contents.gender_based_violence.index', compact('gender_based_violence'));
    }

    public function gender_based_violence_store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'images' => 'nullable|string',
            'video_links' => 'nullable|array',
            'video_links.*' => 'nullable|url',
        ]);

        $gender_based_violence_data = ContentSetup::where('menu_name', 'gender_based_violence')->first();

        if ($gender_based_violence_data) {

            $gender_based_violence_data->title = $request->title;
            $gender_based_violence_data->description = $request->description;
            $gender_based_violence_data->images = $request->images;
            $gender_based_violence_data->video_links = json_encode($request->video_links);
            $gender_based_violence_data->save();

            flash(translate('Gender Based Violence page contents updated successfully'))->success();
        } else {

            $gender_based_violence = new ContentSetup();
            $gender_based_violence->menu_name = 'gender_based_violence';
            $gender_based_violence->title = $request->title;
            $gender_based_violence->description = $request->description;
            $gender_based_violence->images = $request->images;
            $gender_based_violence->video_links = json_encode($request->video_links);
            $gender_based_violence->save();

            flash(translate('Gender Based Violence page contents added successfully'))->success();
        }

        return redirect()->back();
    }


    public function faq()
    {
        $faqs = ContentSetup::where('menu_name', 'faq')->get();
        return view('backend.setup_contents.faq.index', compact('faqs'));
    }
    public function faq_store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);
        $faq = new ContentSetup();
        $faq->menu_name = 'faq';
        $faq->title = $request->title;
        $faq->description = $request->description;
        $faq->save();
        flash(translate('FAQ page content added successfully'))->success();
        return redirect()->back();
    }
    public function faq_update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);
        $faq_data = ContentSetup::where('menu_name', 'faq')->where('id', $id)->first();
        if ($faq_data) {

            $faq_data->title = $request->title;
            $faq_data->description = $request->description;
            $faq_data->save();

            flash(translate('FAQ page content updated successfully'))->success();
        }
        return redirect()->back();
    }
    public function faq_delete($id)
    {
        $faq_data = ContentSetup::where('menu_name', 'faq')->where('id', $id)->first();
        $faq_data->delete();

        return redirect()->back();
    }



    public function contact()
    {
        $contact = ContentSetup::where('menu_name', 'contact')->first();
        return view('backend.setup_contents.contact.index', compact('contact'));
    }

    public function contact_store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'images' => 'nullable|string',
            'video_links' => 'nullable|array',
            'video_links.*' => 'nullable|url',
        ]);

        $contactdata = ContentSetup::where('menu_name', 'contact')->first();

        if ($contactdata) {

            $contactdata->title = $request->title;
            $contactdata->description = $request->description;
            $contactdata->images = $request->images;
            $contactdata->video_links = json_encode($request->video_links);
            $contactdata->save();

            flash(translate('Contact page content updated successfully'))->success();
        } else {

            $contact = new ContentSetup();
            $contact->menu_name = 'contact';
            $contact->title = $request->title;
            $contact->description = $request->description;
            $contact->images = $request->images;
            $contact->video_links = json_encode($request->video_links);
            $contact->save();

            flash(translate('Contact page content added successfully'))->success();
        }

        return redirect()->back();
    }



    public function privacy_policy()
    {
        $privacy_policy = ContentSetup::where('menu_name', 'privacy_policy')->first();
        return view('backend.setup_contents.privacy_policy.index', compact('privacy_policy'));
    }

    public function privacy_policy_store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $privacy_policydata = ContentSetup::where('menu_name', 'privacy_policy')->first();

        if ($privacy_policydata) {

            $privacy_policydata->title = $request->title;
            $privacy_policydata->description = $request->description;
            $privacy_policydata->save();

            flash(translate('Privacy Policy page content updated successfully'))->success();
        } else {

            $privacy_policy = new ContentSetup();
            $privacy_policy->menu_name = 'privacy_policy';
            $privacy_policy->title = $request->title;
            $privacy_policy->description = $request->description;
            $privacy_policy->save();

            flash(translate('Privacy Policy page content added successfully'))->success();
        }

        return redirect()->back();
    }
}
