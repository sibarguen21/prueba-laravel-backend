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
        CREATE VIEW v_client_summaries AS
        SELECT 
            c.id, 
            c.name, 
            c.email, 
            COUNT(o.id) as total_orders, 
            SUM(o.amount) as total_spent
        FROM clients c
        LEFT JOIN orders o ON c.id = o.client_id
        GROUP BY c.id, c.name, c.email
    ");
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_summaries_view');
    }
};
