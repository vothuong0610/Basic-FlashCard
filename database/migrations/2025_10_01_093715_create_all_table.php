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
         // Users
        Schema::create('users', function (Blueprint $table) {
            $table->id('user_id');
            $table->string('user_name', 50)->unique();
            $table->string('password', 255);
            $table->string('password_confirmation', 255);
            $table->string('email', 100)->unique();
            $table->string('fullname', 100)->nullable();
            $table->text('description')->nullable();
            $table->string('avatar', 255)->nullable();
            $table->integer('total_points')->default(0);
            $table->integer('total_study_time')->default(0);
            $table->text('information')->nullable();
            $table->boolean('profile_completed')->default(false);
            $table->timestamps();
        });

        // data users
        Schema::create('data_users', function (Blueprint $table) {
            $table->id('data_user_id');
            $table->dateTime('date')->nullable();
            $table->string('english_level', 255)->nullable();
            $table->text('reason')->nullable();
            $table->string('time_per_day', 255)->nullable();

            $table->unsignedBigInteger('user_id')->unique();
            $table->timestamps();
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
        });

        // friend
         Schema::create('friends', function (Blueprint $table) {
            $table->id('friend_id');
            $table->unsignedBigInteger('sender_id');
            $table->unsignedBigInteger('receiver_id');
            $table->enum('status', ['pending', 'accepted', 'declined'])->default('pending');
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('sender_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->foreign('receiver_id')->references('user_id')->on('users')->onDelete('cascade');
        });

        // StudySets
        Schema::create('study_sets', function (Blueprint $table) {
            $table->id('set_id');
            $table->unsignedBigInteger('user_id');
            $table->string('title', 100);
            $table->enum('type', ['1','2'])->comment("1=vocab, 2=grammar"); // 1=vocab, 2=grammar
            $table->text('description')->nullable();
            $table->string('image', 255)->nullable();
            $table->integer('estimated_time')->default(0);
            $table->boolean('is_public')->default(true);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent();


            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
        });

        // // Vocabulary
        // Schema::create('vocabulary', function (Blueprint $table) {
        //     $table->id('vocab_id');
        //     $table->unsignedBigInteger('set_id');
        //     $table->string('word', 100);
        //     $table->text('meaning');
        //     $table->text('example')->nullable();
        //     $table->string('image', 255)->nullable();
        //     $table->string('audio', 255)->nullable();
        //     $table->boolean('check')->default(false);
        //     $table->string('wordtype', 255)->nullable();
        //     $table->dateTime('created_at')->useCurrent();
        //     $table->dateTime('updated_at')->useCurrent();
        //     $table->foreign('set_id')->references('set_id')->on('study_sets')->onDelete('cascade');
        // });
  //global vocab
        Schema::create('global-vocab', function(Blueprint $table){
            $table->id('id_word');
            $table->string('word', 255);
            $table->string('type');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent();
        });

        //global ex
        Schema::create('global-ex', function(Blueprint $table){
            $table->id('id');
            $table->unsignedBigInteger('id_word');
            $table->text('ex');
            $table->text('meaning')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent();
            $table->foreign('id_word')->references('id_word')->on('global-vocab')->onDelete('cascade');
        });
        // Vocabulary
        Schema::create('vocabulary', function (Blueprint $table) {
            $table->id('vocab_id');
            $table->unsignedBigInteger('set_id');
            $table->unsignedBigInteger('global_vocab_id');
            $table->text('meaning');
            $table->text('example')->nullable();
            $table->string('image', 255)->nullable();
            $table->string('audio', 255)->nullable();
            $table->boolean('check')->default(false);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent();
            $table->foreign('set_id')->references('set_id')->on('study_sets')->onDelete('cascade');
            $table->foreign('global_vocab_id')->references('id_word')->on('global-vocab')->onDelete('cascade');
        });


        // Grammar
        Schema::create('grammar', function (Blueprint $table) {
            $table->id('grammar_id');
            $table->unsignedBigInteger('set_id');
            $table->string('title', 100);
            $table->text('description');
            $table->text('example')->nullable();
            $table->dateTime('created_at')->useCurrent();

            $table->foreign('set_id')->references('set_id')->on('study_sets')->onDelete('cascade');
        });

        // Exercises
        Schema::create('exercises', function (Blueprint $table) {
            $table->id('exercise_id');
            $table->unsignedBigInteger('set_id');
            $table->enum('type', ['vocab','grammar','listening','matching','sentence']);
            $table->text('question');
            $table->text('answer');
            $table->json('options')->nullable();

            $table->foreign('set_id')->references('set_id')->on('study_sets')->onDelete('cascade');
        });

        // Practice
            Schema::create('practice', function (Blueprint $table){
                $table->id('practice_id');
                $table->text('sentence');
                $table->text('translation');
                $table->string('word', 255);
            });

        // User_progress
        Schema::create('user_progress', function (Blueprint $table) {
            $table->id('progress_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('set_id');
            $table->dateTime('learned_at')->useCurrent();

            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->foreign('set_id')->references('set_id')->on('study_sets')->onDelete('cascade');
        });

        // Roles
        Schema::create('roles', function (Blueprint $table) {
            $table->id('role_id');
            $table->string('role_name', 255);
        });

        // Permissions
        Schema::create('permissions', function (Blueprint $table) {
            $table->id('permission_id');
            $table->string('permission_name', 255);
        });

        // Role_user
        Schema::create('role_user', function (Blueprint $table) {
            $table->unsignedBigInteger('role_id');
            $table->unsignedBigInteger('user_id');

            $table->foreign('role_id')->references('role_id')->on('roles')->onDelete('cascade');
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
        });

        // Permission_role
        Schema::create('permission_role', function (Blueprint $table) {
            $table->unsignedBigInteger('permission_id');
            $table->unsignedBigInteger('role_id');

            $table->foreign('permission_id')->references('permission_id')->on('permissions')->onDelete('cascade');
            $table->foreign('role_id')->references('role_id')->on('roles')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permission_role');
        Schema::dropIfExists('role_user');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('user_progress');
        Schema::dropIfExists('exercises');
        Schema::dropIfExists('grammar');
        Schema::dropIfExists('vocabulary');
        Schema::dropIfExists('study_sets');
        Schema::dropIfExists('friends');
        Schema::dropIfExists('data_users');
        Schema::dropIfExists('users');
        Schema::dropIfExists('practice');
        Schema::dropIfExists('global-vocab');
        Schema::dropIfExists('global-ex');
    }
};