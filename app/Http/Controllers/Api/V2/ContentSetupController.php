<?php

namespace App\Http\Controllers\Api\V2;

use App\Models\ContentSetup;
use App\Models\Upload;
use Request;

class ContentSetupController extends Controller
{
    public function page_content($name)
    {
        if ($name == 'faq') {
            $page_content = ContentSetup::where('menu_name', $name)->orderBy('id', 'desc')->get();
        } else {
            $page_content = ContentSetup::where('menu_name', $name)->first();

            if ($page_content->images == null) {
                $page_content->images = null;
            } else {
                $imageIds = explode(',', $page_content->images);
                foreach ($imageIds as $image) {
                    $img = Upload::where('id', $image)->first();
                    $images[] = $img->file_name;
                }
                $page_content->images = $images;
            }


            if ($page_content->video_links) {
                $video_links = json_decode($page_content->video_links, true);
                $video_links = array_filter(array_map('trim', $video_links));
                $page_content->video_links = $video_links;
            }
        }

        if ($page_content) {

            return response()->json([
                'result' => true,
                'message' => 'Content fetched successfully.',
                'data' => $page_content
            ]);
        } else {

            return response()->json([
                'result' => true,
                'message' => 'Content fetching error.',
                'data' => null
            ]);
        }
    }
}
