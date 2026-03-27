<?php
    
namespace App\Http\Controllers\Backend;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\ImageManagerStatic as Image;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use DB;
use Auth;

use App\Models\Banners;
use App\Models\Customers;
use App\Models\AdminActivities;

    
class CustomersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
         $this->middleware('permission:customers-list|customers-create|customers-edit|customers-delete', ['only' => ['index','store']]);
         $this->middleware('permission:customers-create', ['only' => ['create','store']]);
         $this->middleware('permission:customers-edit', ['only' => ['edit','update','changePasswors','updatePassword']]);
         //$this->middleware('permission:customers-delete', ['only' => ['destroy']]);
         date_default_timezone_set('Asia/Dubai');
    }
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return view('backend.customers.index');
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
         $totalRecords = Customers::select('count(*) as allcount')->count();
         $totalRecordswithFilter = Customers::select('count(*) as allcount')
                                    ->where(function($query) use ($searchValue) {
                                        $query->where('customers.id','like',"%{$searchValue}%")
                                                ->orwhere('customers.first_name','like',"%{$searchValue}%")   
                                                ->orwhere('customers.last_name','like',"%{$searchValue}%")
                                                ->orwhere('customers.contact_number','like',"%{$searchValue}%")
                                                ->orwhere('customers.email','like',"%{$searchValue}%");
                                    })
                                    ->count();

         // Fetch records
         $records = Customers::orderBy($columnName,$columnSortOrder)
                        ->select('customers.id','customers.email','customers.first_name','customers.last_name','customers.contact_number','customers.status','customers.created_at')
                        ->where(function($query) use ($searchValue) {
                                $query->where('customers.id','like',"%{$searchValue}%")
                                        ->orwhere('customers.first_name','like',"%{$searchValue}%")   
                                        ->orwhere('customers.last_name','like',"%{$searchValue}%")
                                        ->orwhere('customers.contact_number','like',"%{$searchValue}%")
                                        ->orwhere('customers.email','like',"%{$searchValue}%");
                            })
                        ->skip($start)
                        ->take($rowperpage)
                        ->get();

         $data_arr = array();
         
         foreach($records as $record){
            $actions    = " ";
            $actions   .= "<a title='Edit Details' href='".route('customers.edit',$record->id)."'  class='pull-left' style='margin-right: 3px;'><i class='fas fa-edit'></i></a> ";
            $actions   .= "<a title='Change Password' href='".route('customers.change-password',$record->id)."'  class='pull-left' style='margin-right: 3px;'><i class='fas fa-key'></i></a> ";

            /*$actions   .= "<a title='Pickup Details' href='".route('bookings.getDetails',$record->id)."'  class='pull-left' style='margin-right: 3px;'><i class='fas fa-shuttle-van'></i></a> ";*/

            if($record->status==0){
                $status = '<span style="color:orange;">Not Active</span>';
            }else if($record->status==1){
                $status = '<span style="color:green;">Active</span>';
            }else if($record->status==2){
                $status = '<span style="color:red;">Blocked</span>';
            }

            $data_arr[] = array(
                "id"                =>  $record->id,
                "first_name"        =>  $record->first_name,
                "last_name"         =>  $record->last_name,
                "email"             =>  $record->email,
                "contact_number"    =>  $record->contact_number,
                "status"            =>  $status,
                "registred_date"    =>  date('d-M-Y h:i a',strtotime($record->created_at)),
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
    
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.customers.create');
    }
    
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
        $this->validate($request, [
            'first_name'        =>  'required|max:255',
            'last_name'         =>  'required|max:255',
            'contact_number'    =>  'required|max:255',
            'emirates_id'       =>  'required|max:255',
            'eid_expiry_date'   =>  'required|max:255',
            'email'             =>  'required|string|email|max:255|unique:customers',
            'password'          =>  'required|string|min:6|same:confirm_password',
        ]);
        
        Customers::create([
            'first_name'        =>  $request->first_name,
            'last_name'         =>  $request->last_name,
            'contact_number'    =>  $request->contact_number,
            'emirates_id'       =>  $request->emirates_id,
            'eid_expiry_date'   =>  date('Y-m-d',strtotime($request->eid_expiry_date)),
            'email'             =>  $request->email,
            'password'          =>  Hash::make($request->password),
            'status'            =>  $request->status,
        ]);

        $admin_activity = AdminActivities::create([
            'user_id' => Auth::user()->id,
            'activity' => 'added new customer',
        ]);
    
        return redirect()->route('customers.index')
                        ->with('success','Customer added successfully');
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    /*public function show($id)
    {
        $role = Role::find($id);
        $rolePermissions = Permission::join("role_has_permissions","role_has_permissions.permission_id","=","permissions.id")
            ->where("role_has_permissions.role_id",$id)
            ->get();
    
        return view('backend.roles.show',compact('role','rolePermissions'));
    }*/
    
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Customers::find($id);
    
        return view('backend.customers.edit',compact('data'));
    }
    
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'first_name'        =>  'required|max:255',
            'last_name'         =>  'required|max:255',
            'contact_number'    =>  'required|max:255',
            'emirates_id'       =>  'required|max:255',
            'eid_expiry_date'   =>  'required|max:255',
        ]);

        $data                   =   Customers::find($id);
        $data->first_name       =   $request->first_name;
        $data->last_name        =   $request->last_name;
        $data->contact_number   =   $request->contact_number;
        $data->emirates_id      =   $request->emirates_id;
        $data->eid_expiry_date  =   date('Y-m-d',strtotime($request->eid_expiry_date));
        $data->status           =   $request->status;
        $data->save();
        
        $admin_activity = AdminActivities::create([
            'user_id' => Auth::user()->id,
            'activity' => 'updated customer details of '.$request->input('name'),
        ]);
    
        return redirect()->route('customers.index')
                        ->with('success','Details updated successfully');
    }
    
    public function changePasswors($id){
        $data = Customers::find($id);
        return view('backend.customers.change_password',compact('data'));
    }

    public function updatePassword(Request $request, $id){
        $this->validate($request, [
            'password'          =>  'required|string|min:6|same:confirm_password',
        ]);
        $data                   =   Customers::find($id);
        $data->password           =   Hash::make($request->password);
        $data->save();

        $admin_activity = AdminActivities::create([
            'user_id' => Auth::user()->id,
            'activity' => 'updated customer password of '.$request->input('name'),
        ]);
    
        return redirect()->route('customers.index')
                        ->with('success','Password updated successfully');

    }
}