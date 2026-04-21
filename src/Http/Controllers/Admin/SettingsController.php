<?php

/**
 * Questions & Answers - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Questions\Http\Controllers\Admin;

use Contensio\Questions\Support\QuestionsConfig;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = QuestionsConfig::all();
        return view('contensio-questions::admin.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'page_title'           => 'nullable|string|max:200',
            'page_slug'            => 'nullable|string|max:100|regex:/^[a-z0-9\-]+$/',
            'per_page'             => 'nullable|integer|min:5|max:100',
            'allow_guests'         => 'nullable|boolean',
            'require_auth_to_vote' => 'nullable|boolean',
            'allow_downvotes'      => 'nullable|boolean',
        ]);

        QuestionsConfig::save([
            'page_title'           => strip_tags(trim($request->input('page_title', 'Questions & Answers'))),
            'page_slug'            => trim($request->input('page_slug', 'questions')) ?: 'questions',
            'per_page'             => (int) $request->input('per_page', 20),
            'allow_guests'         => (bool) $request->input('allow_guests'),
            'require_auth_to_vote' => (bool) $request->input('require_auth_to_vote'),
            'allow_downvotes'      => (bool) $request->input('allow_downvotes', true),
        ]);

        return back()->with('success', 'Settings saved.');
    }
}
