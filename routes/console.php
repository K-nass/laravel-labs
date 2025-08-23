<?php

use App\Models\Comment;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;




Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    $oldComments = Comment::where('created_at', '<', now()->subDays(30))->get();
    info("Deleting " . $oldComments->count() . " old comments");
    
    Comment::where('created_at', '<', now()->subDays(30))->delete();

})->everyMinute();