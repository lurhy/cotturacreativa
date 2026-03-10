<?php

//use NZTim\Mailchimp\Mailchimp;

Route::group(['prefix' => 'api'], function () {

    Route::group(['prefix' => 'v1'], function () {

        Route::group(['prefix' => 'mailchimp'], function () {

            Route::get('test', function(){
/*
                $member = (new \NZTim\Mailchimp\Member('gionatan@quivi.it'))
                    ->merge_fields([
                        'FNAME' => 'Gionatan',
                        'LNAME' => 'Quintini'
                        ])
                    ->confirm(false);

                Mailchimp::addUpdateMember(env('MC_LIST_ID'), $member);
*/
            });
        });
    });
});
