<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class APIController extends Controller
{

    /*================================================================================================
        No           : 1
        Purpose      : Learning-detail page - upcoming event SEO
        Created By   : Vidhi Desai
        Created On   : 03-12-2024
        Updated On   : 03-12-2024
    ================================================================================================*/

    public function fetchEventsDataSeo()
    {
        $eventId = request()->query('id');
        $event_data = DB::table('articles')

            ->select(
                'id',
                'title',
                'meta_title',
                'meta_tags',
                'meta_description',
                'focus_phrase',
                'canonical_url',
                'schema',
                'seo_image_name',
                'seo_alt_text',
                'seo_image_title',
            )
            ->where('status', 1)
            ->where('type', 2)
            ->where('id', $eventId)
            ->get();
        return view('web.learning-details', ['event_data' => $event_data]);
    }

    /*================================================================================================
        No           : 2
        Purpose      : About us - SEO
        Created By   : Vidhi Desai
        Created On   : 03-12-2024
        Updated On   : 03-12-2024
    ================================================================================================*/
    public function AboutusSeo()
    {
        $about_us = DB::table('page_contents')
            ->select(
                'title',
                'image',
                'seo_alt_text',
                'seo_image_name',
                'seo_image_title',
                'meta_title',
                'meta_keywords',
                'meta_description',
                'focus_phrase',
                'focus_phrase',
                'schema',
                'canonical_url',
            )
            ->where('type', 1)
            ->where('status', 1)
            ->whereNull('deleted_at')
            ->get();

        return view('web.about-us', ['about_us' => $about_us]);
    }

    /*================================================================================================
        No           : 3
        Purpose      : Contact us - SEO
        Created By   : Vidhi Desai
        Created On   : 03-12-2024
        Updated On   : 03-12-2024
    ================================================================================================*/
    public function ContactusSeo()
    {
        $contact_us = DB::table('page_contents')
            ->select(
                'title',
                'image',
                'seo_alt_text',
                'seo_image_name',
                'seo_image_title',
                'meta_title',
                'meta_keywords',
                'meta_description',
                'focus_phrase',
                'focus_phrase',
                'schema',
                'canonical_url',
            )
            ->where('type', 2)
            ->where('status', 1)
            ->whereNull('deleted_at')
            ->get();

        return view('web.contact-us', ['contact_us' => $contact_us]);
    }

    /*================================================================================================
        No           : 4
        Purpose      : Resource - SEO
        Created By   : Vidhi Desai
        Created On   : 03-12-2024
        Updated On   : 03-12-2024
    ================================================================================================*/
    public function ResourceSeo()
    {
        $resource = DB::table('page_contents')
            ->select(
                'title',
                'image',
                'seo_alt_text',
                'seo_image_name',
                'seo_image_title',
                'meta_title',
                'meta_keywords',
                'meta_description',
                'focus_phrase',
                'focus_phrase',
                'schema',
                'canonical_url',
            )
            ->where('type', 3)
            ->where('status', 1)
            ->whereNull('deleted_at')
            ->get();

        return view('web.resource-hub', ['resource' => $resource]);
    }

    /*================================================================================================
        No           : 5
        Purpose      : Main page SEO
        Created By   : Vidhi Desai
        Created On   : 04-12-2024
        Updated On   : 04-12-2024
    ================================================================================================*/

    public function homepageSeo()
    {
        $homepage = DB::table('page_contents')
            ->select(
                'title',
                'meta_title',
                'meta_keywords',
                'meta_description',
                'focus_phrase',
                'focus_phrase',
                'schema',
                'canonical_url',
            )
            ->where('type', 4)
            ->where('status', 1)
            ->whereNull('deleted_at')
            ->get();
        $mainbanner = DB::table('articles')->select(
            'id',
            'meta_title',
            'meta_tags',
            'meta_description',
            'focus_phrase',
            'canonical_url',
            'schema',
            'seo_image_name',
            'seo_alt_text',
            'seo_image_title',
        )
            ->where('status', 1)
            ->where('type', 1)
            ->get();

        $Hpbanner = DB::table('event_gallery')->select(
            'id',
            'meta_title',
            'meta_keywords',
            'meta_description',
            'focus_phrase',
            'canonical_url',
            'schema',
            'seo_image_name',
            'seo_alt_text',
            'seo_image_title',
        )
            ->where('status', 1)
            ->whereNull('deleted_at')
            ->get();
        $url= DB::table('homepage_popup')
        ->select('url')->wherenull('deleted_at')->where('status',1)->first();
        return view('web.index', [
            'homepage' => $homepage,
            'mainbanner' => $mainbanner,
            'Hpbanner' => $Hpbanner,
            'url'=>$url,
        ]);
        return view('web.index', ['homepage' => $homepage]);
    }


     /*================================================================================================
        No           : 6
        Purpose      : Main page SEO
        Created By   : Vidhi Desai
        Created On   : 04-12-2024
        Updated On   : 04-12-2024
    ================================================================================================*/
    public function LearningSeo()
    {
        $learning = DB::table('page_contents')
            ->select(
                'title',
                'seo_alt_text',
                'seo_image_name',
                'seo_image_title',
                'meta_title',
                'meta_keywords',
                'meta_description',
                'focus_phrase',
                'focus_phrase',
                'schema',
                'canonical_url',
            )
            ->where('type', 5)
            ->where('status', 1)
            ->whereNull('deleted_at')
            ->get();

        return view('web.learning', ['learning' => $learning]);
    }
}
