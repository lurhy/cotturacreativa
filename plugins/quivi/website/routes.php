<?php

use Rainlab\User\Models\User;
use Quivi\Website\Models\Form;

use Illuminate\Support\Facades\Input;


Route::group(['prefix' => 'api'], function () {

    Route::group(['prefix' => 'v1'], function () {

        Route::group(['prefix' => 'forms', 'middleware' => ['web', 'Quivi\Profile\Classes\BackendUserMiddleware']], function () {

            Route::get('giassai', function (){
                // Perché giassai...
                return array('giassai' => 1);
            });

            Route::get('export/{form_id}', function ($form_id){

                $form = Form::find($form_id);
                
                if ($form){
                    $results = [];
                    $keys = [];

                    foreach ($form->submissions as $item){
                        $row = [];

                        foreach ($item->getAttributes() as $key => $value){

                            switch ($key){
                                case 'deleted_at':
                                    break;
                                case 'data':
                                    if ($value) {
                                        foreach (json_decode($value,true) as $k => $v){
                                            if (in_array($k, $form->field_codes)){
                                                $row[$k] = str_replace('"','""', $v);
                                                if (!in_array($k, $keys)) {
                                                    $keys[] = $k;
                                                }
                                            }
                                        }
                                    }
                                    break;
                                default:
                                    $row[$key] = $value;
                                    if (!in_array($key, $keys)) {
                                        $keys[] = $key;
                                    }
                            }
                        }

                        $results[] = $row;

                    }

                    $name = 'submissions.csv';
                    
                    $headers = [
                        'Content-Disposition' => 'attachment; filename='. $name,
                    ];


                    return response()->stream(function() use ($results, $keys){
    
                        echo implode(",", $keys)."\n";

                        foreach($results as $result){
                            $values = [];
                            foreach ($keys as $key){
                                $values[] = (!empty($result[$key]) ? 
                                    ( 
                                        is_array($result[$key]) ? 
                                            implode(' - ', $result[$key]) :
                                            $result[$key] 
                                    ) : 
                                    null
                                );
                            }
                            echo '"'.implode('","', array_values($values)).'"'."\n";
                        }
    
                    }, 200, $headers);

                } else {
                    return [
                        'result' => 'KO',
                        'message' => 'Form non trovato'
                    ];
                }


            });

        });
    });


});