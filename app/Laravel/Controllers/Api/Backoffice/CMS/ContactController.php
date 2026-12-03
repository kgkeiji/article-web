<?php

namespace App\Laravel\Controllers\Api\Backoffice\CMS;

use App\Laravel\Models\CMS\Contact;

class ContactController extends SectionController
{
    protected string $modelClass = Contact::class;
    protected string $page = 'contact';
    protected array $sections = ['conversation', 'help', 'closing'];
    protected array $titleSections = ['conversation', 'help'];
}
