<?php 

namespace App\Repositories\API;

use App\Models\Setting as ModelsSetting;
use Setting;

class HomeRepository{

    public static function banner()
    {
        # code...

        $data = ModelsSetting::where('key','banner-app')->get();
       
        $result = $data->map(function($q){
           return [
                asset('media').'/'.$q->value
           ]; 
        })->flatten();

        return $result;

    }
}