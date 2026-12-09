<?php

namespace App\Laravel\Controllers\Api\Backoffice\CMS;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Models\CMS\About;
use App\Laravel\Requests\Api\Backoffice\SectionRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\PageTransformer;
use App\Laravel\Transformers\TransformerManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Throwable;

class AboutController extends Controller
{
    use ResponseGenerator;

    protected $data, $guard, $response, $response_code, $transformer;

    private const SECTIONS = ['heading', 'intro', 'body', 'mission'];

    private const TITLE_SECTIONS = ['heading'];

    public function __construct()
    {
        parent::__construct();
        $this->transformer = new TransformerManager;
        $this->guard = 'admin_api';
    }

    public function index(PageRequest $request)
    {
        $about = About::whereIn('section', self::SECTIONS)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate($request->input('per_page', 10));

        $this->response['status'] = true;
        $this->response['status_code'] = 'ABOUT_PAGE_SECTION_LIST';
        $this->response['msg'] = 'About page section list.';
        $this->response = array_merge($this->response, $this->response_pagination($about));
        $this->response['data'] = $this->transformer->transform($about, new PageTransformer, 'collection');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function show(PageRequest $request, $id = null)
    {
        $about = About::whereIn('section', self::SECTIONS)->find($id);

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

    public function store(PageRequest $request)
    {
        $section = $request->input('section');
        $validator = Validator::make(
            $request->all(),
            SectionRequest::rules(
                is_string($section) ? $section : null,
                self::SECTIONS,
                self::TITLE_SECTIONS
            ),
            SectionRequest::messages(self::SECTIONS)
        );
        if ($validator->fails()) {
            return response()->json($this->api_response([
                'status' => false,
                'status_code' => 'INVALID_DATA',
                'msg' => 'Incomplete or invalid input',
                'has_requirements' => true,
                'errors' => $validator->errors(),
            ]), 422);
        }
        $validated = $validator->validated();

        DB::beginTransaction();

        try {
            $about = new About;
            $about->section = $validated['section'];
            $about->title = $validated['title'] ?? null;
            $about->content = $validated['content'];
            $about->is_active = $validated['is_active'] ?? true;
            $about->save();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'ABOUT_PAGE_SECTION_CREATED';
            $this->response['msg'] = 'About page section was successfully created.';
            $this->response['data'] = $this->transformer->transform($about, new PageTransformer, 'item');
            $this->response_code = 201;
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('Failed to create CMS content.', ['page' => 'about', 'exception' => $e]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = 'Server error. Please try again later.';
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function update(PageRequest $request, $id = null)
    {
        $about = About::whereIn('section', self::SECTIONS)->find($id);

        if (! $about) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'ABOUT_PAGE_SECTION_NOT_FOUND';
            $this->response['msg'] = 'About page section not found.';
            $this->response_code = 404;

            goto callback;
        }

        $request->merge(['section' => $request->input('section', $about->section)]);
        $section = $request->input('section');
        $validator = Validator::make(
            $request->all(),
            SectionRequest::rules(
                is_string($section) ? $section : null,
                self::SECTIONS,
                self::TITLE_SECTIONS
            ),
            SectionRequest::messages(self::SECTIONS)
        );
        if ($validator->fails()) {
            return response()->json($this->api_response([
                'status' => false,
                'status_code' => 'INVALID_DATA',
                'msg' => 'Incomplete or invalid input',
                'has_requirements' => true,
                'errors' => $validator->errors(),
            ]), 422);
        }
        $validated = $validator->validated();

        DB::beginTransaction();

        try {
            $about->section = $validated['section'];
            $about->title = $validated['title'] ?? null;
            $about->content = $validated['content'];

            if (array_key_exists('is_active', $validated)) {
                $about->is_active = $validated['is_active'];
            }

            $about->save();
            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'ABOUT_PAGE_SECTION_UPDATED';
            $this->response['msg'] = 'About page section was successfully updated.';
            $this->response['data'] = $this->transformer->transform($about, new PageTransformer, 'item');
            $this->response_code = 200;
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('Failed to update CMS content.', [
                'page' => 'about',
                'record_id' => $about->getKey(),
                'exception' => $e,
            ]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = 'Server error. Please try again later.';
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function destroy(PageRequest $request, $id = null)
    {
        $about = About::whereIn('section', self::SECTIONS)->find($id);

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
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('Failed to delete CMS content.', [
                'page' => 'about',
                'record_id' => $about->getKey(),
                'exception' => $e,
            ]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = 'Server error. Please try again later.';
            $this->response_code = 500;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function deleted(PageRequest $request)
    {
        $about = About::onlyTrashed()
            ->whereIn('section', self::SECTIONS)
            ->orderByDesc('deleted_at')
            ->orderByDesc('id')
            ->paginate($request->input('per_page', 10));

        $this->response['status'] = true;
        $this->response['status_code'] = 'DELETED_ABOUT_PAGE_SECTION_LIST';
        $this->response['msg'] = 'Deleted about page section list.';
        $this->response = array_merge($this->response, $this->response_pagination($about));
        $this->response['data'] = $this->transformer->transform($about, new PageTransformer, 'collection');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function restore(PageRequest $request, $id = null)
    {
        $about = About::onlyTrashed()
            ->whereIn('section', self::SECTIONS)
            ->find($id);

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
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('Failed to restore CMS content.', [
                'page' => 'about',
                'record_id' => $about->getKey(),
                'exception' => $e,
            ]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = 'Server error. Please try again later.';
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }
}
