<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Workspace;
use App\Models\User;
use App\Models\WorkspaceInvitation;
use Illuminate\Support\Str;



class WorkspaceInvitationController extends Controller
{
    //
    public function invite(Request $request, $workspaceId)
    {
        $request->validate([
            'email' => 'required|email',
            'role' => 'required'
        ]);

        $workspace = Workspace::findOrFail($workspaceId);

        // cek owner
        if ($workspace->owner_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Forbidden'
            ], 403);
        }

        $invitation = WorkspaceInvitation::create([
            'workspace_id' => $workspace->id,
            'email' => $request->email,
            'role' => $request->role,
            'token' => Str::random(64)
        ]);

        return response()->json([
            'message' => 'Invitation created',
            'invitation' => $invitation
        ]);
    }

    public function accept(Request $request, $token)
    {
        $invitation = WorkspaceInvitation::where('token', $token)
            ->where('accepted', false)
            ->first();

        if (!$invitation) {
            return response()->json([
                'message' => 'Invitation invalid'
            ], 404);
        }

        $workspace = $invitation->workspace;

        $workspace->users()->attach($request->user()->id, [
            'role' => $invitation->role
        ]);

        $invitation->update([
            'accepted' => true
        ]);

        return response()->json([
            'message' => 'Joined workspace'
        ]);
    }
}
