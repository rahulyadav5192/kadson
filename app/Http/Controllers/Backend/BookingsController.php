<?php

    

namespace App\Http\Controllers\Backend;





use Illuminate\Http\Request;

use Intervention\Image\ImageManagerStatic as Image;

use App\Http\Controllers\Controller;

use Spatie\Permission\Models\Role;

use Spatie\Permission\Models\Permission;

use DB;

use Auth;



use App\Models\Bookings;

use App\Models\Cart;

use App\Models\AdminActivities;





    

class BookingsController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */

    function __construct()

    {

         $this->middleware('permission:bookings-list', ['only' => ['index','show','getBookingDetails']]);

         date_default_timezone_set('Asia/Dubai');

    }

    

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function index(Request $request)

    {

        return view('backend.bookings.index');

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



     // Total records

     $totalRecords = Bookings::select('count(*) as allcount')->where('bookings.status',1)->where('bookings.customer_id','!=',NULL)->count();

     $totalRecordswithFilter = Bookings::select('count(*) as allcount')

                                ->where('bookings.status',1)

                                ->where('bookings.customer_id','!=',NULL)

                                ->where('bookings.id', 'like', '%' .$searchValue . '%')

                                ->count();



     // Fetch records

    //  $records = Bookings::orderBy($columnName,$columnSortOrder)
    $records = Bookings::orderBy('bookings.updated_at','desc')

                    ->select('bookings.id','bookings.email','customers.first_name','customers.last_name','bookings.failure_reason','bookings.updated_at')

                    ->leftJoin('customers','bookings.customer_id','=','customers.id')

                    ->where('bookings.status',1)

                    ->where('bookings.customer_id','!=',NULL)

                    ->where(function($query) use ($searchValue) {

                            $query->where('bookings.id','like',"%{$searchValue}%")

                                    ->orwhere('customers.first_name','like',"%{$searchValue}%")   

                                    ->orwhere('customers.first_name','like',"%{$searchValue}%")

                                    ->orwhere('bookings.email','like',"%{$searchValue}%");

                        })

                    ->skip($start)

                    ->take($rowperpage)

                    ->get();



     $data_arr = array();

     

     foreach($records as $record){

        $actions    = " ";

        $actions   .= "<a title='View Details' href='".route('bookings.getDetails',$record->id)."'  class='pull-left' style='margin-right: 3px;'><i class='fa fa-eye'></i></a> ";



        /*$actions   .= "<a title='Pickup Details' href='".route('bookings.getDetails',$record->id)."'  class='pull-left' style='margin-right: 3px;'><i class='fas fa-shuttle-van'></i></a> ";*/



        



        $data_arr[] = array(

            "id"                =>  $record->id,

            "first_name"        =>  $record->first_name,

            "last_name"         =>  $record->last_name,

            "email"             =>  $record->email,

            "failure_reason"    =>  $record->failure_reason,

            "updated_at"        =>  date('d-M-Y h:i a',strtotime($record->updated_at)),

            "actions"           =>  $actions,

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



   public function getBookingDetails($booking_id){

        $data = Cart::select(

                        'customers.first_name',

                        'customers.last_name',

                        'customers.email',

                        'customers.contact_number',

                        'customers.emirates_id',

                        'customers.eid_expiry_date',

                        'bookings.id as booking_id',

                        'bookings.merchantReference',

                        'bookings.amount',

                        'bookings.failure_code',

                        'bookings.failure_reason',

                        'bookings.is_promocode',

                        'bookings.promocode',

                        'bookings.reduction_percentage',

                        'carts.item_name',

                        'product_items.image',
                         'product_items.price as product_price',

                        'carts.price',

                        'carts.quantity',
                        'bookings.delivery_date',
                        'bookings.address',
                         'bookings.days',


                      

                    )

                    ->leftJoin('bookings','carts.booking_id','=','bookings.id')

                    ->leftJoin('customers','bookings.customer_id','=','customers.id')

                    ->rightJoin('product_items','carts.item_id','=','product_items.id')

                    ->where('bookings.status',1)

                    ->where('bookings.customer_id','!=',NULL)

                    ->where('bookings.id',$booking_id)

                    ->get();



        return view('backend.bookings.show',compact('data'));

   }

}