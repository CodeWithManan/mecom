<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DateTime;
use App\Models\Order; 
use App\Models\User;
class ReportController extends Controller
{
    public function reportView()
    {
    	return view('backend.report.view_report');
    }// End Method
    public function searchByDate(Request $request)
    {
        $date = new DateTime($request->date);
        $format_date = $date->format('d F Y');
        $orders_data = Order::where('order_date',$format_date)->latest()->get();
    	return view('backend.report.report_by_date',compact('orders_data','format_date'));
    }// End Method 
    public function searchByMonth(Request $request)
    {
        $month = $request->month_name;
        $year = $request->year_name;
        $orders_data = Order::where('order_month',$month)->where('order_year',$year)->latest()->get();
        
    	return view('backend.report.report_by_month',compact('orders_data','month','year'));
    }// End Method  searchByYear
        public function searchByYear(Request $request)
    {
        $year = $request->year;
        $orders_data = Order::where('order_year',$year)->where('order_year',$year)->latest()->get();
        
    	return view('backend.report.report_by_year',compact('orders_data','year'));
    }// End Method  reportViewByCustomer
         public function reportViewByCustomer()
    {
        $orders_data = User::where('role','user')->latest()->get();
    	return view('backend.report.report_by_customer',compact('orders_data'));
    }// End Method searchByCustomer
      public function searchByCustomer(Request $request)
    {
        $customer_id = $request->customer_id;
        $orders_data = Order::where('user_id',$customer_id)->latest()->get();
        
    	return view('backend.report.report_view_by_customer',compact('orders_data'));
    }// End Method  reportViewByCustomer
}
