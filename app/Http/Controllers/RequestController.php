<?php

namespace App\Http\Controllers;

use App\Models\Approval;
use App\Models\Item;
use App\Models\Request as ModelRequest;
use App\Models\RequestItem;
use App\Models\StatusHistory;
use App\Models\Stock;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use function Symfony\Component\Clock\now;

class RequestController extends Controller
{
    public function create(Request $request) {
        // return text('Tes');
        DB::beginTransaction();

        try {
            $user_id = Auth::id();

            if ($request->request_name === null || $request->request_note === null) {
                DB::rollBack();
                return response()->json([
                    'message' => 'Request name and note has to be filled!'
                ], 400);
            }
            
            // Create requests
            $requests = ModelRequest::create([
                'user_id' => $user_id,
                'request_name' => $request->request_name,
                'request_note' => $request->request_note,
                'request_status' => 'submitted',
            ]);

            // Insert all request items and the quantity
            $items = $request->items;
            $request_items = [];
            foreach ($items as $item) {
                // Check item_id availability
                $check_item = Item::where('id', $item['item_id'])->get();
                if ($check_item->isEmpty()) {
                    DB::rollBack();
                    return response()->json([
                        'message' => "Item' id not found!"
                    ], 404);
                }

                $request_items[] = [
                    'request_id' => $requests->id,
                    'item_id' => $item['item_id'],
                    'amount_required' => $item['amount_required'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            RequestItem::insert($request_items);

            // Cerate new status history
            $history = StatusHistory::create([
                'user_id' => $user_id,
                'request_id' => $requests->id,
                'status' => 'submitted'
            ]);
            
            DB::commit();

            return response()->json([
                'message' => 'Request created successfully',
                'data' => [
                    'request' => $requests,
                    'history' => $history
                ]
            ], 201);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            return response()->json([
                'message' => 'Internal server error'
            ], 500);
        }
    }

    public function index(Request $request) {
        $status = $request->query('status');
        if ($status) {
            $request_with_status = ModelRequest::with('request_items')->where('request_status', $status)->get();
            
            if ($request_with_status->isEmpty()) {
                return response()->json([
                    'message' => "Request with $status status is not available!"
                ], 404);
            }

            return response()->json([
                'message' => "Get all requests with status $status success!",
                'data' => $request_with_status
            ], 200);
        }

        $all_request = ModelRequest::with('request_items')->get();
        if ($all_request->isEmpty()) {
            return response()->json([
                'message' => 'We have no request lists yet!'
            ], 404);
        }

        return response()->json([
            'message' => 'Get all request lists success!',
            'data' => $all_request
        ], 200);
    }

    public function verify(string $id) {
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
            
            // Check request status (must be 'submitted')
            if ($request_po->request_status !== 'submitted') {
                DB::rollBack();
                return response()->json([
                    'message' => 'Cannot verify except a submitted request!'
                ], 400);
            }

            // Check user who handle (must be employee role from Purchasing department)
            $user = User::with('department')->where('id', $user_id)->first();
            $user_role = $user->role;
            $user_department = $user->department->department_name;
            if ($user_role !== 'employee' || $user_department !== 'Purchasing') {
                DB::rollBack();
                return response()->json([
                    'message' => 'Only employee from Purchasing department can verify this request!',
                    'data' => [
                        'logged_in_user' => "$user->name, $user_role from $user_department department"
                    ]
                ], 403);
            }

            // Update request from submitted to verified
            $status = 'verified';
            $request_po->update([
                'request_status' => $status
            ]);

            // Create status history
            StatusHistory::create([
                'user_id' => $user_id,
                'request_id' => $request_po->id,
                'status' => $status
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Request verified successfully!'
            ], 200);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            return response()->json([
                'message' => 'Internal server error!'
            ], 500);
        }
    }

    public function check_stock(Request $request, string $id) {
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
            
            // Check request status (must be 'approved')
            if ($request_po->request_status !== 'approved') {
                DB::rollBack();
                return response()->json([
                    'message' => 'Cannot check beside a approved request!'
                ], 400);
            }

            // Check user who handle (must be employee role from Warehouse department)
            $user = User::with('department')->where('id', $user_id)->first();
            $user_role = $user->role;
            $user_department = $user->department->department_name;
            if ($user_role !== 'employee' || $user_department !== 'Warehouse') {
                DB::rollBack();
                return response()->json([
                    'message' => 'Only employee from Warehouse department can check this request!',
                    'data' => [
                        'logged_in_user' => "$user->name, $user_role from $user_department department"
                    ]
                ], 403);
            }

            // Update every request_items
            $items = $request->items;
            foreach ($items as $item) {
                $item_available = RequestItem::where('id', $item['id'])->where('request_id', $id)->first();
                if ($item_available === null) {
                    DB::rollBack();
                    return response()->json([
                        'message' => 'Wrong request items id!'
                    ], 400);
                }
                
                if (!$item['status']) {
                    DB::rollBack();
                    return response()->json([
                        'message' => 'Item status has to be filled!'
                    ], 400);
                }
                $item_available->update([
                    'status' => $item['status'],
                    'amount_to_procure' => $item['amount_to_procure']
                ]);
                
                // ASSUMPTION, reduce stock after checking done (try to avoid simple stock race condition after checking done)
                $item_stock = Stock::where('item_id', $item_available->item_id)->lockForUpdate()->first();
                if (!$item_stock) {
                DB::rollBack();
                return response()->json([
                    'message' => 'Stock not found!'
                ], 404);
            }
                // To avoid item to be minus, don't immediately reduce total stock with amount_required,
                // because if required is more than total stock, it will be minus, where it has to be key to procurement.
                // Solution = reduce amount_required with amount_to_procure (atp) first, because atp is manually checked 
                // by Warehouse (in this case, backend believed it), but still need more validation.
                $amount_required = $item_available->amount_required;
                $amount_to_procure = $item['amount_to_procure'];
                if ($amount_to_procure > $amount_required) {
                    DB::rollBack();
                    return response()->json([
                        'message' => 'Invalid amount to procure!'
                    ], 400);
                }
                $ammount_to_reduce = $amount_required - $amount_to_procure;
                
                $updated_total_stock = $item_stock['total_stocks'] - $ammount_to_reduce;
                $item_stock->update([
                    'total_stocks' => $updated_total_stock
                ]);
            }

            // Update request status
            $status = 'checked_stock';
            $request_po->update([
                'request_status' => $status
            ]);

            // Create status history
            StatusHistory::create([
                'user_id' => $user_id,
                'request_id' => $request_po->id,
                'status' => $status
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Request checked!'
            ], 200);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            return response()->json([
                'Internal server error!'
            ], 500);
        }
    }
}
