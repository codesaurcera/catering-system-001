<?php  
use Illuminate\Support\Facades\Auth;

function app_details(){
    $appDetails = new \stdClass();
    $appDetails->app_name = 'Catering Services';
    $appDetails->app_logo = '/assets/media/catering-logo.png';
    $appDetails->app_currency = '₱';
    return $appDetails;
};

function cart_flag(){
    $user = Auth::user();
    $count = \App\Models\Cart::where('id',$user->id)->count();
    $badge_num = $count > 0 ? $count : '';
    return $badge_num;
};

?>