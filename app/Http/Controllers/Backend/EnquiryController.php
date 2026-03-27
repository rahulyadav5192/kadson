<?php
    
namespace App\Http\Controllers\Backend;
    
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\AdminActivities;
use App\Models\ContactDetails;
use App\Models\ContactUs;
use App\Models\ProductItems;


use Spatie\Permission\Models\Role;
use DB;
use Hash;
use Illuminate\Support\Arr;
use Auth;
    
class EnquiryController extends Controller
{

    function __construct()
    {
         $this->middleware('permission:enquiry', ['only' => ['index','update']]);
         date_default_timezone_set('Asia/Dubai');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return view('backend.enquiry.index');
    }
    
    
    public function show(Request $request){

         ## Read value
         $draw = $request->get('draw');
         $start = $request->get("start");
         $rowperpage = $request->get("length"); // Rows display per page

         $columnIndex_arr = $request->get('order');
         $columnName_arr = $request->get('columns');
         $order_arr = $request->get('order');
         $search_arr = $request->get('search');

         $columnIndex = $columnIndex_arr[0]['column']; // Column index
         $columnName = $columnName_arr[$columnIndex]['data']; // Column name
         $columnSortOrder = $order_arr[0]['dir']; // asc or desc
         $searchValue = $search_arr['value']; // Search value

         $columnName = 'updated_at';
         $columnSortOrder = 'DESC';

         // Total records
         $totalRecords = ContactUs::select('count(*) as allcount')->count();
         $totalRecordswithFilter = ContactUs::select('count(*) as allcount')
                                    ->where('email', 'like', '%' .$searchValue . '%')
                                    ->count();

         // Fetch records
         $records = ContactUs::orderBy($columnName,$columnSortOrder)
                        ->where('email','like',"%{$searchValue}%")
                        ->skip($start)
                        ->take($rowperpage)
                        ->get();

         $data_arr = array();
         
         foreach($records as $record){
            $actions    = " ";
            $actions   .= "<a title='Edit Details' href='".route('enquiry.edit',$record->id)."'  class='pull-left' style='margin-right: 3px;'><i class='fas fa-eye'></i></a> ";

            /*$actions   .= "<a title='Pickup Details' href='".route('bookings.getDetails',$record->id)."'  class='pull-left' style='margin-right: 3px;'><i class='fas fa-shuttle-van'></i></a> ";*/

            if($record->status==0){
                $status = '<span style="color:orange;">Not Active</span>';
            }else if($record->status==1){
                $status = '<span style="color:green;">Active</span>';
            }

            
            $data_arr[] = array(
                "name"              =>  $record->name,
                "email"             =>  $record->email,
                "actions"           => $actions,
            );
         }

         $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordswithFilter,
            "aaData" => $data_arr
         );

         echo json_encode($response);
         exit;
    }
     /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = ContactUs::findOrFail($id);
        $product = null;
        $enquiredProducts = collect();

        $message = (string) ($data->message ?? '');
        if ($message !== '' && preg_match('/Enquiry Products:\s*(.*)$/si', $message, $matches)) {
            $lines = preg_split('/\r\n|\r|\n/', trim((string) ($matches[1] ?? ''))) ?: [];
            $parsedItems = [];
            foreach ($lines as $line) {
                $line = trim((string) $line);
                if ($line === '') {
                    continue;
                }
                $line = ltrim($line, "- \t");
                if (!preg_match('/Product ID:\s*(\d+)/i', $line, $idMatch)) {
                    continue;
                }
                $pid = (int) $idMatch[1];
                $qty = 1;
                $engraving = '';
                if (preg_match('/Qty:\s*(\d+)/i', $line, $qtyMatch)) {
                    $qty = max(1, (int) $qtyMatch[1]);
                }
                if (preg_match('/Engraving:\s*(.*)$/i', $line, $engravingMatch)) {
                    $engraving = trim((string) ($engravingMatch[1] ?? ''));
                }
                $parsedItems[] = [
                    'product_id' => $pid,
                    'quantity' => $qty,
                    'engraving_details' => $engraving,
                ];
            }

            if (!empty($parsedItems)) {
                $ids = collect($parsedItems)->pluck('product_id')->unique()->values()->all();
                $productsMap = ProductItems::whereIn('id', $ids)->get()->keyBy('id');
                $enquiredProducts = collect($parsedItems)->map(function ($item) use ($productsMap) {
                    return (object) [
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'engraving_details' => $item['engraving_details'],
                        'product' => $productsMap->get($item['product_id']),
                    ];
                });
            }
        }

        if ($enquiredProducts->isEmpty() && !empty($data->product_id)) {
            $product = ProductItems::where('id', (int) $data->product_id)->first();
        }
    
        return view('backend.enquiry.edit', compact('data', 'product', 'enquiredProducts'));
    }
    
}