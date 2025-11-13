    <?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration
    {
        /**
         * Run the migrations.
         */
        public function up(): void
        {
            Schema::table('peminjamans', function (Blueprint $table) {
                // Menambahkan kolom untuk metode pengambilan
                $table->string('metode_pengambilan')->default('Online')->after('status');
                
                // Menambahkan kolom untuk tanggal pengembalian (jika fisik)
                $table->date('tanggal_pengembalian')->nullable()->after('metode_pengambilan');
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            Schema::table('peminjamans', function (Blueprint $table) {
                $table->dropColumn(['metode_pengambilan', 'tanggal_pengembalian']);
            });
        }
    };
    