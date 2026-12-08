<?php

namespace App\Laravel\Controllers\Api\Backoffice\CMS;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Models\Page;
use App\Laravel\Requests\Api\Backoffice\CmsPageRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\{PageTransformer, TransformerManager};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AboutController extends Controller
{
    use ResponseGenerator;

    protected $data, $guard, $response, $response_code, $transformer;

    public function __construct()
    {
        parent::__construct();
        $this->transformer = new TransformerManager;
        $this->guard = 'admin_api';
    }

    public function index(PageRequest $request)
    {
        $about = Page::where('page_type', 'about')
            ->orderBy('position')
            ->paginate($request->input('per_page', 10));

        $this->response['status'] = true;
        $this->response['status_code'] =   'ABOUT_PAGE_SECTION_LIST';
        $this->response['msg'] =  'About page section list.';
        $this->response = array_merge($this->response, $this->response_pagination($about));
        $this->response['data'] = $this->transformer->transform($about, new PageTransformer, 'collection');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function show(PageRequest $request, $id = null)
    {
        $about = Page::withTrashed()->where('page_type', 'about')->find($id);

        if (! $about) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'ABOUT_PAGE_SECTION_NOT_FOUND';
            $this->response['msg'] = 'About page section not found.';
            $this->response_code = 404;

            goto callback;
        }

        $this->response['status'] = true;
        $this->response['status_code'] = 'ABOUT_PAGE_SECTION_DETAIL';
        $this->response['msg'] = 'About page section details.';
        $this->response['data'] = $this->transformer->transform($about, new PageTransformer, 'item');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function store(CmsPageRequest $request)
    {
        DB::beginTransaction();

        try {
            $about = new Page();
            $about->title = $request->input('title');
            $about->content = $request->input('content');
            $about->page_type = "about";
            $about->position = (Page::where('page_type', 'about')->max('position') ?? 0) + 1;
            $about->save();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'ABOUT_PAGE_SECTION_CREATED';
            $this->response['msg'] = 'About page section was successfully created.';
            $this->response['data'] = $this->transformer->transform($about, new PageTransformer, 'item');
            $this->response_code = 201;
        } catch (\Exception $e) {
            DB::rollback();

            Log::info('ERROR: ', [$e]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = "Server Error: Code #{$e->getMessage()}";
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function update(CmsPageRequest $request, $id = null)
    {
        $about = Page::where('page_type', 'about')->find($id);

        if (! $about) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'ABOUT_PAGE_SECTION_NOT_FOUND';
            $this->response['msg'] = 'About page section not found.';
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();

        try {

            if ($request->filled('title')) {
                $about->title = $request->input('title');
            }

            if ($request->filled('content')) {
                $about->content = $request->input('content');
            }
            $about->save();
            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'ABOUT_PAGE_SECTION_UPDATED';
            $this->response['msg'] = 'About page section was successfully updated.';
            $this->response['data'] = $this->transformer->transform($about, new PageTransformer, 'item');
            $this->response_code = 200;
        } catch (\Exception $e) {
            DB::rollback();

            Log::info('ERROR: ', [$e]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = "Server Error: Code #{$e->getMessage()}";
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function destroy(PageRequest $request, $id = null)
    {
        $about = Page::where('page_type', 'about')->find($id);

        if (! $about) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'ABOUT_PAGE_SECTION_NOT_FOUND';
            $this->response['msg'] = 'About page section not found.';
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();

        try {
            $about->delete();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'ABOUT_PAGE_SECTION_ARCHIVED';
            $this->response['msg'] = 'About page section was successfully archived.';
            $this->response['data'] = $this->transformer->transform($about, new PageTransformer, 'item');
            $this->response_code = 200;
        } catch (\Exception $e) {
            DB::rollback();

            Log::info('ERROR: ', [$e]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = "Server Error: Code #{$e->getMessage()}";
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function deleted(PageRequest  $request)
    {

        $about = Page::onlyTrashed()
            ->where('page_type', 'about')
            ->orderBy('position')
            ->paginate($request->input('per_page', 10));

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "DELETED_ABOUT_PAGE_SECTION_LIST";
        $this->response['msg'] = "Deleted about page section list.";
        $this->response = array_merge($this->response, $this->response_pagination($about));
        $this->response['data'] = $this->transformer->transform($about, new PageTransformer(), 'collection');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function restore(PageRequest $request, $id = null)
    {
        $about = Page::onlyTrashed()->where('page_type', 'about')->find($id);

        if (! $about) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'ABOUT_PAGE_SECTION_NOT_FOUND';
            $this->response['msg'] = 'About page section not found.';
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();

        try {
            $about->restore();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'ABOUT_PAGE_SECTION_RESTORED';
            $this->response['msg'] = 'About page section was successfully restored.';
            $this->response['data'] = $this->transformer->transform($about, new PageTransformer, 'item');
            $this->response_code = 200;
        } catch (\Exception $e) {
            DB::rollback();

            Log::info('ERROR: ', [$e]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = "Server Error: Code #{$e->getMessage()}";
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }
}
