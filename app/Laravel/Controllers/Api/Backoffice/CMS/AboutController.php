<?php

namespace App\Laravel\Controllers\Api\Backoffice\CMS;

use App\Laravel\Models\CMS\About;

class AboutController extends SectionController
{
    protected string $modelClass = About::class;
    protected string $page = 'about';
    protected array $sections = ['heading', 'intro', 'body', 'mission'];
    protected array $titleSections = ['heading'];
}
