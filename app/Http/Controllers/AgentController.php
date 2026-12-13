<?php

namespace App\Http\Controllers;

use App\DocsSearch;
use App\LlmsDocs;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Symfony\Component\Yaml\Yaml;

class AgentController extends Controller
{
    public const CATALOG_LINK = '</.well-known/api-catalog>; rel="api-catalog"; type="application/linkset+json"';
    private const CARD = '/.well-known/mcp/server-card.json';
    private const SKILL = '/.well-known/agent-skills/mage-os-docs/SKILL.md';
    private const HEADERS = [
        'Access-Control-Allow-Origin' => '*',
        'Cache-Control' => 'public, max-age=300',
    ];

    public function apiCatalog()
    {
        $documentation = [['href' => url(self::SKILL), 'type' => 'text/markdown']];

        return response()->json(['linkset' => [
            [
                'anchor' => url('/.well-known/search'),
                'service-desc' => [['href' => url('/openapi.json'), 'type' => 'application/vnd.oai.openapi+json']],
                'service-doc' => $documentation,
            ],
            [
                'anchor' => url('/mcp'),
                'service-desc' => [['href' => url(self::CARD), 'type' => 'application/mcp-server-card+json']],
                'service-doc' => $documentation,
            ],
        ]], 200, self::HEADERS + [
            'Content-Type' => 'application/linkset+json',
            'Link' => self::CATALOG_LINK,
        ]);
    }

    public function aiCatalog()
    {
        $prefix = 'urn:air:'.parse_url(config('app.url'), PHP_URL_HOST).':';

        return response()->json([
            'specVersion' => '1.0',
            'host' => ['displayName' => LlmsDocs::TITLE, 'identifier' => url('/')],
            'entries' => [
                [
                    'identifier' => $prefix.'mcp:docs',
                    'displayName' => 'Mage-OS documentation search',
                    'type' => 'application/mcp-server-card+json',
                    'url' => url(self::CARD),
                    'representativeQueries' => ['Find the plugin guide', 'How do I rotate the encryption key?'],
                ],
                [
                    'identifier' => $prefix.'api:docs',
                    'displayName' => 'Mage-OS documentation API',
                    'type' => 'application/vnd.oai.openapi+json',
                    'url' => url('/openapi.json'),
                    'representativeQueries' => ['List documentation pages', 'Read the installation guide as Markdown'],
                ],
            ],
        ], 200, self::HEADERS);
    }

    public function serverCard()
    {
        $endpoint = url('/mcp');

        // Publish the current card format alongside the original discovery fields.
        return response()->json([
            '$schema' => 'https://static.modelcontextprotocol.io/schemas/v1/server-card.schema.json',
            ...McpController::SERVER,
            'description' => DocsSearch::tool()['description'],
            'remotes' => [[
                'type' => 'streamable-http',
                'url' => $endpoint,
                'supportedProtocolVersions' => McpController::VERSIONS,
            ]],
            'serverInfo' => McpController::SERVER,
            'transport' => ['type' => 'streamable-http', 'endpoint' => $endpoint],
            'capabilities' => McpController::capabilities(),
        ], 200, self::HEADERS);
    }

    public function skills()
    {
        $skill = file_get_contents(resource_path('skills/mage-os-docs/SKILL.md'));
        $frontMatter = Yaml::parse(explode('---', $skill, 3)[1]);

        return response()->json([
            '$schema' => 'https://schemas.agentskills.io/discovery/0.2.0/schema.json',
            'skills' => [[
                'name' => $frontMatter['name'],
                'description' => $frontMatter['description'],
                'type' => 'skill-md',
                'url' => url(self::SKILL),
                'digest' => 'sha256:'.hash('sha256', $skill),
            ]],
        ], 200, self::HEADERS);
    }

    public function skill()
    {
        return response(file_get_contents(resource_path('skills/mage-os-docs/SKILL.md')), 200, self::HEADERS + [
            'Content-Type' => 'text/markdown; charset=UTF-8',
        ]);
    }

    public function search(Request $request, DocsSearch $search)
    {
        try {
            $results = $search->search($request->query('q'));
        } catch (InvalidArgumentException $exception) {
            return response()->json(['error' => $exception->getMessage()], 400);
        }

        return response($results, 200, [
            'Content-Type' => 'text/markdown; charset=UTF-8',
            'Cache-Control' => 'public, max-age=60',
            'Access-Control-Allow-Origin' => '*',
        ]);
    }
}
