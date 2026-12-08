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

class ContactController extends Controller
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
        $contact = Page::where('page_type', 'contact')
            ->orderBy('position')
            ->paginate($request->input('per_page', 10));

        $this->response['status'] = true;
        $this->response['status_code'] = 'CONTACT_PAGE_SECTION_LIST';
        $this->response['msg'] =  'Contact page section list.';
        $this->response = array_merge($this->response, $this->response_pagination($contact));
        $this->response['data'] = $this->transformer->transform($contact, new PageTransformer, 'collection');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function show(PageRequest $request, $id = null)
    {
        $contact = Page::withTrashed()->where('page_type', 'contact')->find($id);

        if (! $contact) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'CONTACT_PAGE_SECTION_NOT_FOUND';
            $this->response['msg'] = 'Contact page section not found.';
            $this->response_code = 404;

            goto callback;
        }

        $this->response['status'] = true;
        $this->response['status_code'] = 'CONTACT_PAGE_SECTION_DETAIL';
        $this->response['msg'] = 'Contact page section details.';
        $this->response['data'] = $this->transformer->transform($contact, new PageTransformer, 'item');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function store(CmsPageRequest $request)
    {
        DB::beginTransaction();

        try {
            $contact = new Page();
            $contact->title = $request->input('title');
            $contact->content = $request->input('content');
            $contact->page_type = "contact";
            $contact->position = (Page::where('page_type', 'contact')->max('position') ?? 0) + 1;
            $contact->save();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'CONTACT_PAGE_SECTION_CREATED';
            $this->response['msg'] = 'Contact page section was successfully created.';
            $this->response['data'] = $this->transformer->transform($contact, new PageTransformer, 'item');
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
        $contact = Page::where('page_type', 'contact')->find($id);

        if (! $contact) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'CONTACT_PAGE_SECTION_NOT_FOUND';
            $this->response['msg'] = 'Contact page section not found.';
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();

        try {

            if ($request->filled('title')) {
                $contact->title = $request->input('title');
            }

            if ($request->filled('content')) {
                $contact->content = $request->input('content');
            }
            $contact->save();
            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'CONTACT_PAGE_SECTION_UPDATED';
            $this->response['msg'] = 'Contact page section was successfully updated.';
            $this->response['data'] = $this->transformer->transform($contact, new PageTransformer, 'item');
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
        $contact = Page::where('page_type', 'contact')->find($id);

        if (! $contact) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'CONTACT_PAGE_SECTION_NOT_FOUND';
            $this->response['msg'] = 'Contact page section not found.';
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();

        try {
            $contact->delete();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'CONTACT_PAGE_SECTION_ARCHIVED';
            $this->response['msg'] = 'Contact page section was successfully archived.';
            $this->response['data'] = $this->transformer->transform($contact, new PageTransformer, 'item');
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

        $contact = Page::onlyTrashed()
            ->where('page_type', 'contact')
            ->orderBy('position')
            ->paginate($request->input('per_page', 10));

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "DELETED_CONTACT_PAGE_SECTION_LIST";
        $this->response['msg'] = "Deleted contact page section list.";
        $this->response = array_merge($this->response, $this->response_pagination($contact));
        $this->response['data'] = $this->transformer->transform($contact, new PageTransformer(), 'collection');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function restore(PageRequest $request, $id = null)
    {
        $contact = Page::onlyTrashed()->where('page_type', 'contact')->find($id);

        if (! $contact) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'CONTACT_PAGE_SECTION_NOT_FOUND';
            $this->response['msg'] = 'Contact page section not found.';
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();

        try {
            $contact->restore();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'CONTACT_PAGE_SECTION_RESTORED';
            $this->response['msg'] = 'Contact page section was successfully restored.';
            $this->response['data'] = $this->transformer->transform($contact, new PageTransformer, 'item');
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
