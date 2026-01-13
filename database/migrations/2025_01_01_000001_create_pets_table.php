<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(){ Schema::create('pets', function(Blueprint $t){$t->id();$t->foreignId('owner_id')->constrained()->onDelete('cascade');$t->string('name');$t->timestamps();}); }
    public function down(){ Schema::dropIfExists('pets'); }
};
