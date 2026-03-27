<?php

namespace App\Http\Controllers;

use App\Models\Approval;
use App\Models\Request as ModelRequest;
use App\Models\StatusHistory;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ApprovalController extends Controller
{
    public function approve(Request $request, string $id) {
        DB::beginTransaction();

        try {
            $user_id = Auth::id();

            // Check request availability
            $request_po = ModelRequest::with('user')->where('id', $id)->first();
            if ($request_po === null) {
                DB::rollBack();
                return response()->json([
                    'message' => 'Request not found!'
                ], 404);
            }
            
            // Check request status (must be 'verified')
            if ($request_po->request_status !== 'verified') {
                DB::rollBack();
                return response()->json([
                    'message' => 'Cannot approve beside a verified request!'
                ], 400);
            }

            // Check user who handle (must be manager role from Purchasing department)
            $user = User::with('department')->where('id', $user_id)->first();
            $user_role = $user->role;
            $user_department = $user->department->department_name;
            if ($user_role !== 'manager' || $user_department !== 'Purchasing') {
                DB::rollBack();
                return response()->json([
                    'message' => 'Only manager from Purchasing department can approve this request!',
                    'data' => [
                        'logged_in_user' => "$user->name, $user_role from $user_department department"
                    ]
                ], 403);
            }

            // Update request from verified to approved
            $status = 'approved';
            $request_po->update([
                'request_status' => $status
            ]);

            // Create approval log
            $note = '';
            if ($request->note === null) {
                $note = 'Request approved!';
            } else {
                $note = $request->note;
            }
            Approval::create([
                'user_id' => $user_id,
                'request_id' => $request_po->id,
                'approval_status' => $status,
                'note' => $note,
            ]);

            // Create status history
            StatusHistory::create([
                'user_id' => $user_id,
                'request_id' => $request_po->id,
                'status' => $status
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Request approved successfully!'
            ], 200);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            return response()->json([
                'message' => 'Internal server error!'
            ], 500);
        }
    }
    
    public function reject(Request $request, string $id) {
        DB::beginTransaction();

        try {
            $user_id = Auth::id();

            // Check request availability
            $request_po = ModelRequest::with('user')->where('id', $id)->first();
            if ($request_po === null) {
                DB::rollBack();
                return response()->json([
                    'message' => 'Request not found!'
                ], 404);
            }
            
            // Check request status (must be 'verified')
            if ($request_po->request_status !== 'verified') {
                DB::rollBack();
                return response()->json([
                    'message' => 'Cannot reject beside a verified request!'
                ], 400);
            }

            // Check user who handle (must be manager role from Purchasing department)
            $user = User::with('department')->where('id', $user_id)->first();
            $user_role = $user->role;
            $user_department = $user->department->department_name;
            if ($user_role !== 'manager' || $user_department !== 'Purchasing') {
                DB::rollBack();
                return response()->json([
                    'message' => 'Only manager from Purchasing department can reject this request!',
                    'data' => [
                        'logged_in_user' => "$user->name, $user_role from $user_department department"
                    ]
                ], 403);
            }

            // Update request from submitted to verified
            $status = 'rejected';
            $request_po->update([
                'request_status' => $status
            ]);

            // Create approval log
            $note = '';
            if ($request->note === null) {
                $note = 'Request rejected!';
            } else {
                $note = $request->note;
            }
            Approval::create([
                'user_id' => $user_id,
                'request_id' => $request_po->id,
                'approval_status' => $status,
                'note' => $note,
            ]);

            // Create status history
            StatusHistory::create([
                'user_id' => $user_id,
                'request_id' => $request_po->id,
                'status' => $status
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Request rejected successfully!'
            ], 200);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            return response()->json([
                'message' => 'Internal server error!'
            ], 500);
        }
    }
}
