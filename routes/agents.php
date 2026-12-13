<?php

use App\Http\Controllers\AgentController;
use App\Http\Controllers\McpController;
use Illuminate\Support\Facades\Route;

Route::prefix('.well-known')->controller(AgentController::class)->group(function () {
    Route::get('api-catalog', 'apiCatalog');
    Route::get('ai-catalog.json', 'aiCatalog');
    Route::get('mcp/server-card.json', 'serverCard');
    Route::get('agent-skills/index.json', 'skills');
    Route::get('agent-skills/mage-os-docs/SKILL.md', 'skill');
    Route::get('search', 'search');
});

Route::match(['get', 'post'], 'mcp', McpController::class);
