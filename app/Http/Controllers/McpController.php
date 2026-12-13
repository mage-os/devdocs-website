<?php

namespace App\Http\Controllers;

use App\DocsSearch;
use Illuminate\Http\Request;
use InvalidArgumentException;
use JsonException;

/** Stateless Streamable HTTP. Only documentation search is exposed. */
class McpController extends Controller
{
    public const SERVER = ['name' => 'org.mage-os/devdocs', 'title' => 'Mage-OS DevDocs', 'version' => '1.0.0'];
    private const PER_REQUEST_VERSION = '2026-07-28';
    private const HANDSHAKE_VERSIONS = ['2025-11-25', '2025-06-18', '2025-03-26'];
    public const VERSIONS = [self::PER_REQUEST_VERSION, ...self::HANDSHAKE_VERSIONS];
    private const HEADERS = ['Cache-Control' => 'no-store'];

    public static function capabilities(): array
    {
        return ['tools' => (object) []];
    }

    public function __invoke(Request $request, DocsSearch $search)
    {
        if ($request->hasHeader('Origin') && $request->header('Origin') !== rtrim(config('app.url'), '/')) {
            return $this->error(null, -32600, 'Invalid origin', 403);
        }
        if (! $request->isMethod('POST')) {
            return response('', 405, ['Allow' => 'POST'] + self::HEADERS);
        }
        if (! $request->isJson()) {
            return $this->error(null, -32600, 'Expected application/json', 415);
        }
        if (! $request->accepts('application/json')) {
            return $this->error(null, -32600, 'This server responds with application/json', 406);
        }
        if (strlen($request->getContent()) > 16384) {
            return $this->error(null, -32600, 'Request too large', 413);
        }

        try {
            $rpc = json_decode($request->getContent(), false, 32, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return $this->error(null, -32700, 'Parse error', 400);
        }

        if (! is_object($rpc) || ($rpc->jsonrpc ?? null) !== '2.0' || ! is_string($rpc->method ?? null)
            || (property_exists($rpc, 'params') && ! is_object($rpc->params))
            || (property_exists($rpc, 'id') && ! is_int($rpc->id) && ! is_string($rpc->id))) {
            return $this->error(null, -32600, 'Invalid request', 400);
        }

        if (! isset($rpc->id)) {
            return response('', 202, self::HEADERS);
        }

        $id = $rpc->id;
        $params = $rpc->params ?? (object) [];
        $version = $request->header('MCP-Protocol-Version', '2025-03-26');
        if (! in_array($version, self::VERSIONS, true)) {
            return $this->error($id, -32022, 'Unsupported protocol version', 400, [
                'requested' => $version, 'supported' => self::VERSIONS,
            ]);
        }

        $modern = $version === self::PER_REQUEST_VERSION;
        $bodyVersion = $params->_meta->{'io.modelcontextprotocol/protocolVersion'} ?? null;
        if (($modern || $bodyVersion !== null) && ($version !== $bodyVersion
            || $request->header('Mcp-Method') !== $rpc->method
            || ($rpc->method === 'tools/call' && ! $this->toolNameMatches($request, $params)))) {
            return $this->error($id, -32020, 'MCP headers do not match request', 400);
        }

        try {
            $result = match ($rpc->method) {
                'initialize' => [
                    'protocolVersion' => in_array($params->protocolVersion ?? null, self::HANDSHAKE_VERSIONS, true)
                        ? $params->protocolVersion : self::HANDSHAKE_VERSIONS[0],
                    'capabilities' => self::capabilities(),
                    'serverInfo' => self::SERVER,
                ],
                'server/discover' => [
                    'supportedVersions' => self::VERSIONS,
                    'capabilities' => self::capabilities(),
                ],
                'ping' => [],
                'tools/list' => ['tools' => [DocsSearch::tool()]]
                    + ($modern ? ['ttlMs' => 300000, 'cacheScope' => 'public'] : []),
                'tools/call' => $this->callTool($params, $search),
                default => null,
            };
        } catch (InvalidArgumentException $exception) {
            return $this->error($id, -32602, $exception->getMessage());
        }

        if ($result === null) {
            return $this->error($id, -32601, 'Method not found', $modern ? 404 : 200);
        }
        if ($modern) {
            $result['resultType'] = 'complete';
            $result['_meta'] = ['io.modelcontextprotocol/serverInfo' => self::SERVER];
        }

        return response()->json(['jsonrpc' => '2.0', 'id' => $id, 'result' => (object) $result], 200, self::HEADERS);
    }

    private function toolNameMatches(Request $request, object $params): bool
    {
        $name = $request->header('Mcp-Name', '');
        if (preg_match('/^=\?base64\?(.+)\?=$/', $name, $encoded)) {
            $name = base64_decode($encoded[1], true);
        }

        return is_string($name) && $name !== '' && $name === ($params->name ?? null);
    }

    private function callTool(object $params, DocsSearch $search): array
    {
        if (($params->name ?? null) !== DocsSearch::NAME || ! is_object($params->arguments ?? null)
            || array_keys((array) $params->arguments) !== ['query']) {
            throw new InvalidArgumentException('Expected '.DocsSearch::NAME.' with a query argument.');
        }

        return ['content' => [['type' => 'text', 'text' => $search->search($params->arguments->query)]]];
    }

    private function error($id, int $code, string $message, int $status = 200, array $data = [])
    {
        $error = compact('code', 'message');
        if ($data) {
            $error['data'] = $data;
        }

        return response()->json(['jsonrpc' => '2.0', 'id' => $id, 'error' => $error], $status, self::HEADERS);
    }
}
