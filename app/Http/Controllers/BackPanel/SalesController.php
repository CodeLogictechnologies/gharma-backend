<?php

namespace App\Http\Controllers\BackPanel;

use App\Http\Controllers\Controller;
use App\Models\BackPanel\Item;
use App\Models\BackPanel\Itemvariation;
use App\Models\BackPanel\SalesVoucher;
use App\Http\Controllers\BsdateController;
use App\Models\User;
use App\Services\WebPushNotifier;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Exception;

class SalesController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('view.sales')) {
            abort(403);
        }

        return view('backend.sales.index');
    }

    public function list(Request $request)
    {
        try {
            if (!auth()->user()->can('view.sales')) {
                throw new Exception('You do not have permission to view this data.');
            }

            $post = $request->all();
            $post['orgid'] = session('orgid');

            $data = SalesVoucher::list($post);
            $i = 0;
            $array = [];
            $filtereddata = ($data["totalfilteredrecs"] > 0 ? $data["totalfilteredrecs"] : $data["totalrecs"]);
            $totalrecs    = $data["totalrecs"];

            unset($data["totalfilteredrecs"]);
            unset($data["totalrecs"]);

            foreach ($data['data'] as $row) {
                $array[$i]["sno"]       = $i + 1;
                $array[$i]["name"]     = $row->name;
                $array[$i]["phone"]  = $row->phone;
                $array[$i]["email"]     = $row->email;
                $array[$i]["voucher_number"]     = $row->voucher_number;
                $array[$i]["created_at"]     = $row->created_at;
                $action  = '';
                if (auth()->user()->can('view.sales')) {
                    $action .= '<a href="javascript:;" title="View"   class="tooltipdiv viewSalesVoucher   " style="color:green;font-size:18px;" data-id="' . $row->id . '"><i class="bx bx-show"></i></a> ';
                }
                $array[$i]["action"] = $action;
                $i++;
            }

            if (!$filtereddata) $filtereddata = 0;
            if (!$totalrecs)    $totalrecs    = 0;

            return response()->json([
                'recordsFiltered' => $filtereddata,
                'recordsTotal'    => $totalrecs,
                'data'            => $array,
            ]);
        } catch (QueryException $e) {
            return response()->json(['recordsFiltered' => 0, 'recordsTotal' => 0, 'data' => []], 500);
        } catch (Exception $e) {
            return response()->json(['recordsFiltered' => 0, 'recordsTotal' => 0, 'data' => []], 500);
        }
    }

    public function form(Request $request)
    {
        try {
            $action = !empty($request->id) ? 'edit.sales' : 'add.sales';

            if (!auth()->user()->can($action)) {
                throw new Exception('You do not have permission to perform this action.');
            }

            $post = $request->all();
            $post['orgid'] = session('orgid');

            $items          = Item::getItem($post, true);
            $itemVariations = Itemvariation::getProductCodes($post, true);
            $customers      = User::getUserData($post, true);

            $data = [
                'items'          => $items,
                'itemVariations' => $itemVariations,
                'customers'      => $customers,
            ];

            if (!empty($request->id)) {
                $result = SalesVoucher::getData($post);
                if (!$result) {
                    throw new Exception("Sales voucher not found", 1);
                }

                $data['id']                    = $result->id;
                $data['voucher_date']          = Carbon::parse($result->voucher_date)->format('Y-m-d');
                $data['voucher_no']            = $result->voucher_no;
                $data['customer_id']           = $result->customer_id;
                $data['order_id']              = $result->order_id;
                $data['remarks']               = $result->remarks;
                $data['bill_discount_percent'] = $result->bill_discount_percent;
                $data['bill_type']             = $result->bill_type ?? 'vat_bill'; // NEW — add right here
                $data['lineItems']             = $result->items;
                $data['customerOrders']        = !empty($result->customer_id)
                    ? SalesVoucher::getCustomerOrders([
                        'orgid'              => $post['orgid'],
                        'customer_id'        => $result->customer_id,
                        'exclude_voucher_id' => $result->id,
                    ])
                    : [];
            } else {
                $bsdate = new BsdateController;
                $data['voucher_date']    = $bsdate->eng_to_nep(Carbon::now()->format('Y-m-d'));
                $data['customerOrders']  = [];
            }
        } catch (QueryException $e) {
            $data['error'] = $this->queryMessage;
        } catch (Exception $e) {
            $data['error'] = $e->getMessage();
        }

        return view('backend.sales.form', $data);
    }

    public function customerOrders(Request $request)
    {

        if (!auth()->user()->can('view.sales')) {
            return response()->json([]);
        }

        $post = $request->all();
        $post['orgid'] = session('orgid');
        $post['exclude_voucher_id'] = $request->exclude_voucher_id;

        $orders = empty($post['customer_id']) ? [] : SalesVoucher::getCustomerOrders($post);

        return response()->json($orders);
    }

    public function itemPrice(Request $request)
    {
        if (!auth()->user()->can('view.sales')) {
            return response()->json([]);
        }
        $post = $request->all();
        $post['orgid'] = session('orgid');

        $pricing = SalesVoucher::getItemPricing($post);

        return response()->json($pricing);
    }

    public function orderItems(Request $request)
    {
        if (!auth()->user()->can('view.sales')) {
            return response()->json(['items' => []]);
        }
        $orgid = session('orgid');

        if (empty($request->order_id)) {
            return response()->json(['items' => []]);
        }

        $items = SalesVoucher::getOrderItems([
            'orgid'    => $orgid,
            'order_id' => $request->order_id,
        ]);

        return response()->json(['items' => $items]);
    }

    public function save(Request $request)
    {
        try {
            $action = !empty($request->id) ? 'edit.sales' : 'add.sales';

            if (!auth()->user()->can($action)) {
                return response()->json(['type' => 'error', 'message' => 'You do not have permission to perform this action.']);
            }

            $rules = [
                'voucher_date'       => 'required|date',
                // 'voucher_no'         => 'required|string|max:255',
                'customer_id'        => 'required',
                'bill_type' => 'required|in:vat_bill,abbreviated_bill',
                'items'              => 'required|array|min:1',
                'items.*.item_id'    => 'required',
                'items.*.qty'        => 'required|numeric|min:0.01',
                'items.*.unit_rate'  => 'required|numeric|min:0',
            ];

            $messages = [
                'voucher_date.required'      => 'Date is required.',
                // 'voucher_no.required'        => 'Bill / Voucher No. is required.',
                'customer_id.required'       => 'Customer is required.',
                'bill_type.required'         => 'Bill type is required.', // NEW
                'bill_type.in'                => 'Invalid bill type.',      // NEW
                'items.required'             => 'At least one item is required.',
                'items.*.item_id.required'   => 'Item is required for each row.',
                'items.*.qty.required'       => 'Quantity is required for each row.',
                'items.*.unit_rate.required' => 'Rate is required for each row.',
            ];

            $validation = Validator::make($request->all(), $rules, $messages);

            if ($validation->fails()) {
                return response()->json([
                    'type'    => 'error',
                    'message' => $validation->errors()->first(),
                ]);
            }

            $post = $request->all();
            $post['orgid'] = session('orgid');
            $post['userid'] = session('userid');

            // Multiple rows can reference the same variation (e.g. wholesale-tier rows), so
            // qty needs to be combined per variation before comparing against remaining stock.
            $qtyByVariation = [];
            foreach ($post['items'] as $it) {
                $vid = $it['variation_id'] ?? null;
                if (!$vid) {
                    continue;
                }
                $qtyByVariation[$vid] = ($qtyByVariation[$vid] ?? 0) + (float) $it['qty'];
            }

            foreach ($qtyByVariation as $variationId => $qty) {
                $remaining = Itemvariation::remainingStock($variationId, $post['orgid'], $post['id'] ?? null);

                if ($qty > $remaining) {
                    $variation = DB::table('itemvariations as iv')
                        ->join('items as i', 'i.id', '=', 'iv.item_id')
                        ->where('iv.id', $variationId)
                        ->select('i.title', 'iv.attribute', 'iv.value')
                        ->first();
                    $label = $variation
                        ? trim($variation->title . ' (' . $variation->attribute . ': ' . $variation->value . ')')
                        : 'this item';

                    return response()->json([
                        'type'    => 'error',
                        // 'message' => "Only {$remaining} unit(s) of {$label} remaining in stock (requested {$qty}).",
                        'message' => "Stock is not available.",
                    ]);
                }
            }

            SalesVoucher::saveData($post);

            WebPushNotifier::notifyLowStock($post['orgid']);

            return response()->json([
                'type'    => 'success',
                'message' => 'Sales voucher saved successfully.',
            ]);
        } catch (QueryException $e) {
            \Log::error('SalesController::save QueryException: ' . $e->getMessage());
            return response()->json([
                'type'    => 'error',
                'message' => $this->queryMessage,
            ]);
        } catch (Exception $e) {
            \Log::error('SalesController::save Exception: ' . $e->getMessage());
            return response()->json([
                'type'    => 'error',
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function view(Request $request)
    {
        try {
            if (!auth()->user()->can('view.sales')) {
                throw new Exception('You do not have permission to view this record.');
            }

            $post = $request->all();
            $post['orgid'] = session('orgid');

            $orderDetail = SalesVoucher::getData($post);

            $voucherDetail = SalesVoucher::getVoucherData($post);

            $data['orderDetail'] = $orderDetail;
            $data['voucherDetail'] = $voucherDetail;
            $data['type']    = 'success';
            $data['message'] = 'Successfully fetched sales voucher.';
        } catch (QueryException $e) {
            \Log::error('SalesController::view QueryException: ' . $e->getMessage());
            $data['type'] = 'error';
            $data['message'] = $this->queryMessage;
        } catch (Exception $e) {
            \Log::error('SalesController::view Exception: ' . $e->getMessage());
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
        }

        return view('backend.sales.view', $data);
    }

    public function delete(Request $request)
    {
        try {
            if (!auth()->user()->can('delete.sales')) {
                throw new Exception('You do not have permission to delete this record.');
            }

            $type = 'success';
            $message = 'Sales voucher deleted successfully';

            $post = $request->all();
            $post['orgid']  = session('orgid');
            $post['userid'] = session('userid');

            DB::beginTransaction();
            SalesVoucher::deleteDate($post);
            DB::commit();
        } catch (QueryException $e) {
            DB::rollBack();
            $type = 'error';
            $message = $this->queryMessage;
        } catch (Exception $e) {
            DB::rollBack();
            $type = 'error';
            $message = $e->getMessage();
        }

        return json_encode(['type' => $type, 'message' => $message]);
    }
}