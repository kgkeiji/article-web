<?php

namespace App\Laravel\Controllers\Api\Backoffice\CMS;

use App\Laravel\Controllers\Api\Controller as BaseController;
use App\Laravel\Requests\Api\Backoffice\SectionRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

abstract class SectionController extends BaseController
{
    use ResponseGenerator;

    protected string $modelClass;

    protected string $page;

    protected array $sections;

    protected array $titleSections;

    public function index(PageRequest $request)
    {
        $modelClass = $this->modelClass;
        $records = $modelClass::query()
            ->whereIn('section', $this->sections)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate($request->input('per_page', 10));

        return $this->respond_with_pagination(
            $records,
            'CMS_' . strtoupper($this->page) . '_LIST',
            ucfirst($this->page) . ' page content list.'
        );
    }

    public function store(PageRequest $request)
    {
        $validated = $request->validate(
            SectionRequest::rules($request->input('section'), $this->sections, $this->titleSections),
            SectionRequest::messages($this->sections)
        );
        $modelClass = $this->modelClass;

        try {
            $record = DB::transaction(function () use ($modelClass, $validated) {
                $record = new $modelClass;
                $this->fill_record($record, $validated);
                $record->is_active = $validated['is_active'] ?? true;
                $record->save();

                return $record;
            });
        } catch (Throwable $e) {
            Log::error('Failed to create CMS content.', [
                'page' => $this->page,
                'exception' => $e,
            ]);

            return $this->server_error();
        }

        return $this->respond([
            'status' => true,
            'status_code' => 'CMS_' . strtoupper($this->page) . '_CREATED',
            'msg' => ucfirst($this->page) . ' page content was successfully created.',
            'data' => $record,
        ], 201);
    }

    public function show(PageRequest $request, $id = null)
    {
        $record = $this->find_record($id);

        if (! $record) {
            return $this->not_found('CMS_CONTENT_NOT_FOUND', 'CMS content not found.');
        }

        return $this->respond([
            'status' => true,
            'status_code' => 'CMS_' . strtoupper($this->page) . '_DETAIL',
            'msg' => ucfirst($this->page) . ' page content detail.',
            'data' => $record,
        ]);
    }

    public function update(PageRequest $request, $id = null)
    {
        $existing = $this->find_record($id);

        if (! $existing) {
            return $this->not_found('CMS_CONTENT_NOT_FOUND', 'CMS content not found.');
        }

        $request->merge(['section' => $request->input('section', $existing->section)]);
        $validated = $request->validate(
            SectionRequest::rules($request->input('section'), $this->sections, $this->titleSections),
            SectionRequest::messages($this->sections)
        );

        try {
            $record = DB::transaction(function () use ($existing, $validated) {
                $this->fill_record($existing, $validated);

                if (array_key_exists('is_active', $validated)) {
                    $existing->is_active = $validated['is_active'];
                }

                $existing->save();

                return $existing;
            });
        } catch (Throwable $e) {
            Log::error('Failed to update CMS content.', [
                'page' => $this->page,
                'record_id' => $existing->getKey(),
                'exception' => $e,
            ]);

            return $this->server_error();
        }

        return $this->respond([
            'status' => true,
            'status_code' => 'CMS_' . strtoupper($this->page) . '_UPDATED',
            'msg' => ucfirst($this->page) . ' page content was successfully updated.',
            'data' => $record,
        ]);
    }

    public function destroy(PageRequest $request, $id = null)
    {
        $record = $this->find_record($id);

        if (! $record) {
            return $this->not_found('CMS_CONTENT_NOT_FOUND', 'CMS content not found.');
        }

        $record->delete();

        return $this->respond([
            'status' => true,
            'status_code' => 'CMS_' . strtoupper($this->page) . '_DELETED',
            'msg' => ucfirst($this->page) . ' page content was successfully deleted.',
        ]);
    }

    public function deleted(PageRequest $request)
    {
        $modelClass = $this->modelClass;
        $records = $modelClass::onlyTrashed()
            ->whereIn('section', $this->sections)
            ->orderByDesc('deleted_at')
            ->orderByDesc('id')
            ->paginate($request->input('per_page', 10));

        return $this->respond_with_pagination(
            $records,
            'DELETED_CMS_' . strtoupper($this->page) . '_LIST',
            'Deleted ' . strtolower($this->page) . ' page content list.'
        );
    }

    public function restore(PageRequest $request, $id = null)
    {
        $modelClass = $this->modelClass;
        $record = $modelClass::onlyTrashed()
            ->whereIn('section', $this->sections)
            ->find($id);

        if (! $record) {
            return $this->not_found('DELETED_CMS_CONTENT_NOT_FOUND', 'Deleted CMS content not found.');
        }

        $record->restore();

        return $this->respond([
            'status' => true,
            'status_code' => 'CMS_' . strtoupper($this->page) . '_RESTORED',
            'msg' => ucfirst($this->page) . ' page content was successfully restored.',
            'data' => $record,
        ]);
    }

    private function fill_record(Model $record, array $validated): void
    {
        $record->section = $validated['section'];
        $record->title = $validated['title'] ?? null;
        $record->content = $validated['content'];
    }

    private function find_record($id): ?Model
    {
        $modelClass = $this->modelClass;

        return $modelClass::query()
            ->whereIn('section', $this->sections)
            ->find($id);
    }

    private function respond_with_pagination($records, string $statusCode, string $message)
    {
        $response = [
            'status' => true,
            'status_code' => $statusCode,
            'msg' => $message,
        ];
        $response = array_merge($response, $this->response_pagination($records));
        $response['data'] = $records->items();

        return $this->respond($response);
    }

    private function not_found(string $statusCode, string $message)
    {
        return $this->respond([
            'status' => false,
            'status_code' => $statusCode,
            'msg' => $message,
        ], 404);
    }

    private function server_error()
    {
        return $this->respond([
            'status' => false,
            'status_code' => 'SERVER_ERROR',
            'msg' => 'Server error. Please try again later.',
        ], 500);
    }

    private function respond(array $response, int $statusCode = 200)
    {
        return response()->json($this->api_response($response), $statusCode);
    }
}
