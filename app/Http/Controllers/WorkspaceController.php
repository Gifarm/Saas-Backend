<?php

namespace App\Http\Controllers;

use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Str;



class WorkspaceController extends Controller
{
    //
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $workspace = Workspace::create([
            'owner_id' => $request->user()->id,
            'name' => $request->name,
            'slug' => Str::slug($request->name . '-' . uniqid())
        ]);

        $workspace->users()->attach($request->user()->id, [
            'role' => 'owner'
        ]);

        return response()->json([
            'message' => 'Workspace created',
            'workspace' => $workspace
        ]);
    }

    public function index(Request $request)
    {
        return $request->user()->workspaces;
    }
}
