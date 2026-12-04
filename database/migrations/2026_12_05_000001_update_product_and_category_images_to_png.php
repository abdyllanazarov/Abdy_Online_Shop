<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach (['products', 'categories'] as $table) {
            DB::table($table)
                ->where('image', 'like', '%.svg')
                ->get(['id', 'image'])
                ->each(function ($row) use ($table) {
                    DB::table($table)
                        ->where('id', $row->id)
                        ->update(['image' => preg_replace('/\.svg$/i', '.png', $row->image)]);
                });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (['products', 'categories'] as $table) {
            DB::table($table)
                ->where('image', 'like', '%.png')
                ->get(['id', 'image'])
                ->each(function ($row) use ($table) {
                    DB::table($table)
                        ->where('id', $row->id)
                        ->update(['image' => preg_replace('/\.png$/i', '.svg', $row->image)]);
                });
        }
    }
};

