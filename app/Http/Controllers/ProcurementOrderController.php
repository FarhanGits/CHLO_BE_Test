<?php

namespace App\Http\Controllers;

use App\Models\ProcurementOrder;
use App\Models\Request as ModelRequest;
use App\Models\RequestItem;
use App\Models\StatusHistory;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProcurementOrderController extends Controller
{
    public function procure(Request $request, string $id) {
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
            
            // Check request status (must be 'checked_stock')
            if ($request_po->request_status !== 'checked_stock') {
                DB::rollBack();
                return response()->json([
                    'message' => 'Cannot procure beside a checked request!'
                ], 400);
            }

            // Check user who handle (must be employee role from Purchasing department)
            $user = User::with('department')->where('id', $user_id)->first();
            $user_role = $user->role;
            $user_department = $user->department->department_name;
            if ($user_role !== 'employee' || $user_department !== 'Purchasing') {
                DB::rollBack();
                return response()->json([
                    'message' => 'Only employee from Purchasing department can check this request!',
                    'data' => [
                        'logged_in_user' => "$user->name, $user_role from $user_department department"
                    ]
                ], 403);
            }

            $request_items = RequestItem::with('request')->where('request_id', $id)->get();
            $request_item_amount = $request_items->count();
            
            // Check if all requests_items available, then no need to procurement and request status become completed
            $check_status = $request_items->pluck('status');
            $available_amount = 0;
            foreach ($check_status as $status) {
                if ($status === 'available') {
                    $available_amount++;
                }
            }
            // If all available, don't create procurement order and only update request status to completed
            $status = 'completed';
            if ($available_amount === $request_item_amount) {
                $request_po->update([
                    'request_status' => $status
                ]);

                // Create history
                StatusHistory::create([
                    'user_id' => $user_id,
                    'request_id' => $request_po->id,
                    'status' => $status
                ]);

                DB::commit();

                return response()->json([
                    'message' => 'All items available, request completed!'
                ], 200);
            }

            // Create procurement order per request items
            $procure_items = [];
            foreach ($request_items as $item) {
                // Check if request item is really need po
                $req_item = RequestItem::where('request_id', $id)
                    ->where('request_item_id', $item->request_item_id)
                    ->where('status', 'need_po')
                    ->first();
                
                if ($req_item === null) {
                    DB::rollBack();
                    return response()->json([
                        'message' => 'Request item invalid!'
                    ], 400);
                }
                
                $procure_items[] = [
                    'request_id' => $id,
                    'request_item_id' => $item->request_item_id,
                    'vendor_id' => $request->vendor_id,
                    'procurement_cost' => $request->procurement_cost
                ];
            }

            // Create procurement_order
            ProcurementOrder::insert($procure_items);

            // Update status from checked_stock to on_procurement
            $request_po->update([
                'request_status' => $status
            ]);

            // Cerate new status history
            StatusHistory::create([
                'user_id' => $user_id,
                'request_id' => $id,
                'status' => $status
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Procurement ordered successfully!'
            ], 201);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            return response()->json([
                'message' => 'Internal server error!'
            ]);
        }
    }
}
