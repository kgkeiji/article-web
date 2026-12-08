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

class HomeController extends Controller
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
        $home = Page::where('page_type', 'home')
            ->orderBy('position')
            ->paginate($request->input('per_page', 10));

        $this->response['status'] = true;
        $this->response['status_code'] = 'HOME_PAGE_SECTION_LIST';
        $this->response['msg'] =  'Home page section list.';
        $this->response = array_merge($this->response, $this->response_pagination($home));
        $this->response['data'] = $this->transformer->transform($home, new PageTransformer, 'collection');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function show(PageRequest $request, $id = null)
    {
        $home = Page::withTrashed()->where('page_type', 'home')->find($id);

        if (! $home) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'HOME_PAGE_SECTION_NOT_FOUND';
            $this->response['msg'] = 'Home page section not found.';
            $this->response_code = 404;

            goto callback;
        }

        $this->response['status'] = true;
        $this->response['status_code'] = 'HOME_PAGE_SECTION_DETAIL';
        $this->response['msg'] = 'Home page section details.';
        $this->response['data'] = $this->transformer->transform($home, new PageTransformer, 'item');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function store(CmsPageRequest $request)
    {
        DB::beginTransaction();

        try {
            $home = new Page();
            $home->title = $request->input('title');
            $home->content = $request->input('content');
            $home->page_type = "home";
            $home->position = (Page::where('page_type', 'home')->max('position') ?? 0) + 1;
            $home->save();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'HOME_PAGE_SECTION_CREATED';
            $this->response['msg'] = 'Home page section was successfully created.';
            $this->response['data'] = $this->transformer->transform($home, new PageTransformer, 'item');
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
        $home = Page::where('page_type', 'home')->find($id);

        if (! $home) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'HOME_PAGE_SECTION_NOT_FOUND';
            $this->response['msg'] = 'Home page section not found.';
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();

        try {

            if ($request->filled('title')) {
                $home->title = $request->input('title');
            }

            if ($request->filled('content')) {
                $home->content = $request->input('content');
            }
            $home->save();
            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'HOME_PAGE_SECTION_UPDATED';
            $this->response['msg'] = 'Home page section was successfully updated.';
            $this->response['data'] = $this->transformer->transform($home, new PageTransformer, 'item');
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
        $home = Page::where('page_type', 'home')->find($id);

        if (! $home) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'HOME_PAGE_SECTION_NOT_FOUND';
            $this->response['msg'] = 'Home page section not found.';
            $this->response_code = 404;

            goto callback;
        }

        if ($home->id == 1) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'CANNOT_ARCHIVE_THIS_HOME_PAGE_SECTION';
            $this->response['msg'] = 'You cannot archive this home page section.';
            $this->response_code = 403;

            goto callback;
        }

        DB::beginTransaction();

        try {
            $home->delete();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'HOME_PAGE_SECTION_ARCHIVED';
            $this->response['msg'] = 'Home page section was successfully archived.';
            $this->response['data'] = $this->transformer->transform($home, new PageTransformer, 'item');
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

        $home = Page::onlyTrashed()
            ->where('page_type', 'home')
            ->orderBy('position')
            ->paginate($request->input('per_page', 10));

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "DELETED_HOME_PAGE_SECTION_LIST";
        $this->response['msg'] = "Deleted home page section list.";
        $this->response = array_merge($this->response, $this->response_pagination($home));
        $this->response['data'] = $this->transformer->transform($home, new PageTransformer(), 'collection');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function restore(PageRequest $request, $id = null)
    {
        $home = Page::onlyTrashed()->where('page_type', 'home')->find($id);

        if (! $home) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'HOME_PAGE_SECTION_NOT_FOUND';
            $this->response['msg'] = 'Home page section not found.';
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();

        try {
            $home->restore();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'HOME_PAGE_SECTION_RESTORED';
            $this->response['msg'] = 'Home page section was successfully restored.';
            $this->response['data'] = $this->transformer->transform($home, new PageTransformer, 'item');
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
