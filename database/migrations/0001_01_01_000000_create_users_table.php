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
        Schema::create('users', function (Blueprint $table) {
            $table->id();//Table è un oggetto, id è un metodo. Id è un dato univico.
            $table->string('name');//Con il metodo string definisco una collona che contenente un dato di tipo stringa con un massimo di 255 caratteri e con il parametro inserito tra le parentesi assegno il nome con cui voglio chiamare quella colonna.
            $table->string('email')->unique();//Anche in questo caso utilizzo dati stringa mentre con il metodo "unique"() definisce che ogni recor deve evere nel campo un valore univoco, non possono quindi esserci nella tabella record che hanno mail uguali.
            $table->timestamp('email_verified_at')->nullable();//timestamp()-> crea due colonne che identificano la data di creazione e la data di aggiornamento del record, mentre il metodo "nullable()" non permette alla colonna di avere come dato valido il dato "null". Di default i database, non accetta dati null, che per PHP è un dato ma dobbiamo indicarlo al database.
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
