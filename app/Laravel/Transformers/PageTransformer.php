<?php

namespace App\Laravel\Transformers;

use App\Laravel\Models\CMS\About;
use App\Laravel\Models\CMS\Contact;
use App\Laravel\Models\CMS\Home;
use App\Laravel\Models\Page;
use App\Laravel\Traits\ResponseGenerator;
use League\Fractal\TransformerAbstract;

class PageTransformer extends TransformerAbstract
{
    use ResponseGenerator;

    public function transform(Page|Home|About|Contact $page): array
    {
        $response = [
            'page_section_id' => $page->getKey() ?: 0,
            'section_title' => $page->title ?: '',
            'section_content' => $page->content ?: '',
            'page_type' => $page instanceof Page ? ($page->page_type ?: '') : strtolower(class_basename($page)),
            'date_created' => $this->date_response($page->created_at),
            'is_archived' => $page->trashed(),
            'archived_at' => $this->date_response($page->deleted_at),
        ];

        if ($page instanceof Home || $page instanceof About || $page instanceof Contact) {
            $response['section'] = $page->section ?: '';
            $response['is_active'] = (bool) $page->is_active;
        }

        return $response;
    }
}
