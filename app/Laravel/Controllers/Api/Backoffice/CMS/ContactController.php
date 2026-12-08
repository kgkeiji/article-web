<?php

namespace App\Laravel\Controllers\Api\Backoffice\CMS;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Models\CMS\Contact;
use App\Laravel\Requests\Api\Backoffice\SectionRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\PageTransformer;
use App\Laravel\Transformers\TransformerManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Throwable;

class ContactController extends Controller
{
    use ResponseGenerator;

    protected $data, $guard, $response, $response_code, $transformer;

    private const SECTIONS = ['conversation', 'help', 'closing'];

    private const TITLE_SECTIONS = ['conversation', 'help'];

    public function __construct()
    {
        parent::__construct();
        $this->transformer = new TransformerManager;
        $this->guard = 'admin_api';
    }

    public function index(PageRequest $request)
    {
        $contact = Contact::whereIn('section', self::SECTIONS)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate($request->input('per_page', 10));

        $this->response['status'] = true;
        $this->response['status_code'] = 'CONTACT_PAGE_SECTION_LIST';
        $this->response['msg'] = 'Contact page section list.';
        $this->response = array_merge($this->response, $this->response_pagination($contact));
        $this->response['data'] = $this->transformer->transform($contact, new PageTransformer, 'collection');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function show(PageRequest $request, $id = null)
    {
        $contact = Contact::whereIn('section', self::SECTIONS)->find($id);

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
            $contact = new Contact;
            $contact->section = $validated['section'];
            $contact->title = $validated['title'] ?? null;
            $contact->content = $validated['content'];
            $contact->is_active = $validated['is_active'] ?? true;
            $contact->save();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'CONTACT_PAGE_SECTION_CREATED';
            $this->response['msg'] = 'Contact page section was successfully created.';
            $this->response['data'] = $this->transformer->transform($contact, new PageTransformer, 'item');
            $this->response_code = 201;
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('Failed to create CMS content.', ['page' => 'contact', 'exception' => $e]);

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
        $contact = Contact::whereIn('section', self::SECTIONS)->find($id);

        if (! $contact) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'CONTACT_PAGE_SECTION_NOT_FOUND';
            $this->response['msg'] = 'Contact page section not found.';
            $this->response_code = 404;

            goto callback;
        }

        $request->merge(['section' => $request->input('section', $contact->section)]);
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
            $contact->section = $validated['section'];
            $contact->title = $validated['title'] ?? null;
            $contact->content = $validated['content'];

            if (array_key_exists('is_active', $validated)) {
                $contact->is_active = $validated['is_active'];
            }

            $contact->save();
            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'CONTACT_PAGE_SECTION_UPDATED';
            $this->response['msg'] = 'Contact page section was successfully updated.';
            $this->response['data'] = $this->transformer->transform($contact, new PageTransformer, 'item');
            $this->response_code = 200;
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('Failed to update CMS content.', [
                'page' => 'contact',
                'record_id' => $contact->getKey(),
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
        $contact = Contact::whereIn('section', self::SECTIONS)->find($id);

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
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('Failed to delete CMS content.', [
                'page' => 'contact',
                'record_id' => $contact->getKey(),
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
        $contact = Contact::onlyTrashed()
            ->whereIn('section', self::SECTIONS)
            ->orderByDesc('deleted_at')
            ->orderByDesc('id')
            ->paginate($request->input('per_page', 10));

        $this->response['status'] = true;
        $this->response['status_code'] = 'DELETED_CONTACT_PAGE_SECTION_LIST';
        $this->response['msg'] = 'Deleted contact page section list.';
        $this->response = array_merge($this->response, $this->response_pagination($contact));
        $this->response['data'] = $this->transformer->transform($contact, new PageTransformer, 'collection');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function restore(PageRequest $request, $id = null)
    {
        $contact = Contact::onlyTrashed()
            ->whereIn('section', self::SECTIONS)
            ->find($id);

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
        } catch (Throwable $e) {
            DB::rollBack();

            Log::error('Failed to restore CMS content.', [
                'page' => 'contact',
                'record_id' => $contact->getKey(),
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
