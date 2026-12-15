<?php

namespace App\Http\Controllers;

use App\Documentation;
use App\DocsSearch;
use App\FaqStructuredData;
use App\LlmsDocs;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\HttpFoundation\AcceptHeader;

class DocsController extends Controller
{
    public const DEFAULT_META_TITLE = 'Mage-OS - Community driven eCommerce';
    public const DEFAULT_META_DESCRIPTION = 'The Mage-OS Association is a non-profit association Formed by people within the Magento community to represent and further the interests of that community as a whole: Merchants, developers, agencies, and all of the many people supporting and supported by this ecosystem.';
    const DEFAULT_META_KEYWORDS = 'Mage-OS DevDocs, Magento Documentation, Magento DevDocs, developer documentation';

    /**
     * The documentation repository.
     *
     * @var \App\Documentation
     */
    protected $docs;

    /**
     * Create a new controller instance.
     *
     * @param  \App\Documentation  $docs
     * @param  \App\LlmsDocs  $llms
     * @return void
     */
    public function __construct(Documentation $docs, private LlmsDocs $llms)
    {
        $this->docs = $docs;
    }

    /**
     * Show the root documentation page (/docs).
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function showRootPage()
    {
        return redirect('docs/'.DEFAULT_VERSION)->header('Link', AgentController::CATALOG_LINK);
    }

    /**
     * Show the documentation index JSON representation.
     *
     * @param  string  $version
     * @param  \App\Documentation  $docs
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function index($version, Documentation $docs)
    {
        if (! $this->isVersion($version)) {
            return redirect('docs/'.DEFAULT_VERSION.'/index.json', 301);
        }

        return response()->json($docs->indexArray($version));
    }

    /**
     * Show a documentation page.
     *
     * @param  string  $version
     * @param  string|null  $page
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response
     */
    public function show($version, $page = null)
    {
        if (! $this->isVersion($version)) {
            return redirect('docs/'.DEFAULT_VERSION.'/'.$version, 301);
        }

        if (! defined('CURRENT_VERSION')) {
            define('CURRENT_VERSION', $version);
        }

        $sectionPage = $page ?: 'installation-guide';
        $headers = [
            'Vary' => 'Accept',
            'Link' => implode(', ', [
                AgentController::CATALOG_LINK,
                '</llms.txt>; rel="index"; type="text/plain"',
                '</docs/'.$version.'/'.rawurlencode($sectionPage).'.md>; rel="alternate"; type="text/markdown"',
            ]),
        ];

        $accept = AcceptHeader::fromString(request()->header('Accept'));
        if ($accept->has('text/markdown') && $accept->get('text/markdown')->getQuality() > 0
            && request()->prefers(['text/html', 'text/markdown']) === 'text/markdown') {
            $source = $this->llms->source($version, $sectionPage);
            if ($source !== null) {
                return response($source, 200, $headers + ['Content-Type' => 'text/markdown; charset=UTF-8']);
            }
        }

        $docPage = $this->docs->get($version, $sectionPage);
        $content = $docPage['content'] ?? null;
        $pageCustomData = $docPage['frontendMatter'] ?? [];
        $metaDescription = $pageCustomData['description'] ?? self::DEFAULT_META_DESCRIPTION;
        $metaKeywords = $pageCustomData['keywords'] ?? self::DEFAULT_META_KEYWORDS;
        $contributors = $pageCustomData['contributors'] ?? false;
        $contributorsData = $contributors ? explode(',', $contributors) : [];

        if (is_null($content)) {
            $redirect = $this->docs->getRedirect($version, $sectionPage);

            if (! is_null($redirect)) {
                return redirect('docs/'.$version.'/'.$redirect, 301);
            }

            $otherVersions = $this->docs->versionsContainingPage($page);

            return response()->view('docs', [
                'title' => 'Page not found',
                'index' => $this->docs->navigation($version),
                'currentPath' => null,
                'content' => view('docs-missing', [
                    'otherVersions' => $otherVersions,
                    'page' => $page,
                ]),
                'currentVersion' => $version,
                'versions' => Documentation::getDocVersions(),
                'currentSection' => $otherVersions->isEmpty() ? '' : '/'.$page,
                'canonical' => null,
                'metaTitle' => 'Page not found',
                'metaDescription' => self::DEFAULT_META_DESCRIPTION,
                'metaKeywords' => self::DEFAULT_META_KEYWORDS,
                'contributors' => [],
            ], 404);
        }

        $title = (new Crawler($docPage['heading']))->filterXPath('//h1');

        $section = '';

        if ($this->docs->sectionExists($version, $page)) {
            $section .= '/'.$page;
        } elseif (! is_null($page)) {
            return redirect('/docs/'.$version);
        }

        $canonical = null;

        if ($this->docs->sectionExists(DEFAULT_VERSION, $sectionPage)) {
            $canonical = 'docs/'.DEFAULT_VERSION.'/'.$sectionPage;
        }

        return response()->view('docs', [
            'title' => count($title) ? $title->text() : self::DEFAULT_META_TITLE,
            'index' => $this->docs->navigation($version),
            'currentPath' => '/docs/'.$version.'/'.$sectionPage,
            'heading' => $docPage['heading'],
            'toc' => $docPage['toc'],
            'content' => $content,
            'currentVersion' => $version,
            'versions' => Documentation::getDocVersions(),
            'currentSection' => $section,
            'canonical' => $canonical,
            'edit_link' => $this->docs->getEditUrl($version, $sectionPage),
            'metaTitle' => count($title) ? $title->text() : self::DEFAULT_META_TITLE,
            'metaDescription' => $metaDescription,
            'metaKeywords' => $metaKeywords,
            'contributors' => $contributorsData,
            'faq' => FaqStructuredData::fromHtml($content),
            'searchTool' => DocsSearch::tool(),
        ], 200, $headers);
    }

    /**
     * Determine if the given URL segment is a valid version.
     *
     * @param  string  $version
     * @return bool
     */
    protected function isVersion($version)
    {
        return array_key_exists($version, Documentation::getDocVersions());
    }
}
