<?php

namespace App\Laravel\Controllers\Api\Backoffice\CMS;

use App\Laravel\Controllers\Api\Controller as BaseController;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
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

        return $this->respondWithPagination(
            $records,
            'CMS_'.strtoupper($this->page).'_LIST',
            ucfirst($this->page).' page content list.'
        );
    }

    public function store(PageRequest $request)
    {
        $validated = $request->validate(
            $this->rules($request->input('section')),
            $this->validationMessages()
        );
        $modelClass = $this->modelClass;

        try {
            $record = DB::transaction(function () use ($modelClass, $validated) {
                $record = new $modelClass;
                $this->fillRecord($record, $validated);
                $record->is_active = $validated['is_active'] ?? true;
                $record->save();

                return $record;
            });
        } catch (Throwable $e) {
            Log::error('Failed to create CMS content.', [
                'page' => $this->page,
                'exception' => $e,
            ]);

            return $this->serverError();
        }

        return $this->respond([
            'status' => true,
            'status_code' => 'CMS_'.strtoupper($this->page).'_CREATED',
            'msg' => ucfirst($this->page).' page content was successfully created.',
            'data' => $record,
        ], 201);
    }

    public function show(PageRequest $request, $id = null)
    {
        $record = $this->findRecord($id);

        if (! $record) {
            return $this->notFound('CMS_CONTENT_NOT_FOUND', 'CMS content not found.');
        }

        return $this->respond([
            'status' => true,
            'status_code' => 'CMS_'.strtoupper($this->page).'_DETAIL',
            'msg' => ucfirst($this->page).' page content detail.',
            'data' => $record,
        ]);
    }

    public function update(PageRequest $request, $id = null)
    {
        $modelClass = $this->modelClass;
        $existing = $this->findRecord($id);

        if (! $existing) {
            return $this->notFound('CMS_CONTENT_NOT_FOUND', 'CMS content not found.');
        }

        $request->merge(['section' => $request->input('section', $existing->section)]);
        $validated = $request->validate(
            $this->rules($request->input('section')),
            $this->validationMessages()
        );

        try {
            $record = DB::transaction(function () use ($modelClass, $validated) {
                $record = new $modelClass;
                $this->fillRecord($record, $validated);
                $record->is_active = $validated['is_active'] ?? true;
                $record->save();

                return $record;
            });
        } catch (Throwable $e) {
            Log::error('Failed to create CMS content version.', [
                'page' => $this->page,
                'record_id' => $existing->getKey(),
                'exception' => $e,
            ]);

            return $this->serverError();
        }

        return $this->respond([
            'status' => true,
            'status_code' => 'CMS_'.strtoupper($this->page).'_UPDATED',
            'msg' => ucfirst($this->page).' page content was successfully updated.',
            'data' => $record,
        ]);
    }

    public function destroy(PageRequest $request, $id = null)
    {
        $record = $this->findRecord($id);

        if (! $record) {
            return $this->notFound('CMS_CONTENT_NOT_FOUND', 'CMS content not found.');
        }

        $record->delete();

        return $this->respond([
            'status' => true,
            'status_code' => 'CMS_'.strtoupper($this->page).'_DELETED',
            'msg' => ucfirst($this->page).' page content was successfully deleted.',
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

        return $this->respondWithPagination(
            $records,
            'DELETED_CMS_'.strtoupper($this->page).'_LIST',
            'Deleted '.strtolower($this->page).' page content list.'
        );
    }

    public function restore(PageRequest $request, $id = null)
    {
        $modelClass = $this->modelClass;
        $record = $modelClass::onlyTrashed()
            ->whereIn('section', $this->sections)
            ->find($id);

        if (! $record) {
            return $this->notFound('DELETED_CMS_CONTENT_NOT_FOUND', 'Deleted CMS content not found.');
        }

        $record->restore();

        return $this->respond([
            'status' => true,
            'status_code' => 'CMS_'.strtoupper($this->page).'_RESTORED',
            'msg' => ucfirst($this->page).' page content was successfully restored.',
            'data' => $record,
        ]);
    }

    private function rules(?string $section): array
    {
        $titleRules = in_array($section, $this->titleSections, true)
            ? ['required', 'string']
            : ['nullable', 'string'];

        return [
            'section' => ['required', 'string', Rule::in($this->sections)],
            'title' => $titleRules,
            'content' => ['required', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    private function fillRecord(Model $record, array $validated): void
    {
        $record->section = $validated['section'];
        $record->title = $validated['title'] ?? null;
        $record->content = $validated['content'];
    }

    private function validationMessages(): array
    {
        $availableSections = implode(', ', $this->sections);

        return [
            'section.required' => 'Choose a section. Available sections: '.$availableSections.'.',
            'section.in' => 'The selected section is invalid. Available sections: '.$availableSections.'.',
        ];
    }

    private function findRecord($id): ?Model
    {
        $modelClass = $this->modelClass;

        return $modelClass::query()
            ->whereIn('section', $this->sections)
            ->find($id);
    }

    private function respondWithPagination($records, string $statusCode, string $message)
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

    private function notFound(string $statusCode, string $message)
    {
        return $this->respond([
            'status' => false,
            'status_code' => $statusCode,
            'msg' => $message,
        ], 404);
    }

    private function serverError()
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
