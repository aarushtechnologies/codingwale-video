<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/r2-test', function () {
    try {

        Storage::disk('r2')->put(
            'test.txt',
            'Hello Codingwale'
        );

        return "SUCCESS";

    } catch (\Exception $e) {

        return response()->json([
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
    }
});
