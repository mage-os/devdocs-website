<?php

namespace App\Http\Controllers;

use App\Documentation;
use App\LlmsDocs;

class LlmsController extends Controller
{
    public function __construct(protected LlmsDocs $llms)
    {
    }

    /**
     * The llms.txt index of the default version.
     */
    public function index()
    {
        return $this->text($this->llms->index(DEFAULT_VERSION), 'text/plain');
    }

    /**
     * All pages of the default version in one file.
     */
    public function full()
    {
        return $this->text($this->llms->full(DEFAULT_VERSION), 'text/plain');
    }

    /**
     * The Markdown source of a page.
     */
    public function markdown(string $version, string $page)
    {
        if (! array_key_exists($version, Documentation::getDocVersions())) {
            abort(404);
        }

        return $this->text($this->llms->source($version, $page), 'text/markdown');
    }

    protected function text(?string $body, string $type)
    {
        if ($body === null) {
            abort(404);
        }

        return response($body, 200, ['Content-Type' => $type.'; charset=UTF-8']);
    }
}
