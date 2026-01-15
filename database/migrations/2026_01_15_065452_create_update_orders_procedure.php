<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
      DB::statement("
        CREATE PROCEDURE sp_update_order_status(IN client_id_param INT, IN new_status VARCHAR(50))
        BEGIN
            UPDATE orders 
            SET status = new_status 
            WHERE client_id = client_id_param;
        END
    ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('update_orders_procedure');
    }
};
