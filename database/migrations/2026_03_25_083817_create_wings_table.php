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
        Schema::create('wings', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('SWAPO Party Youth League');
            $table->string('shortName')->default('SPYL');
            $table->string('description')->default('The militant reserve of the Party. We are the vanguard of the revolution, tasked with mobilizing the Namibian youth towards economic independence and technological advancement.');
            $table->string('logo')->default('https://spyl.swapo.party/images/logo.svg?dpl=dpl_BAfFTYFv3zxoFAPvTPphjccRZtVN');
            $table->string('color')->default('#1976D2');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wings');
    }
};
