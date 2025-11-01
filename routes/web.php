<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeFLController;
use App\Http\Controllers\AboutFLController;
use App\Http\Controllers\ContactFLController;
use App\Http\Controllers\LoginFlController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VocabularyController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\HomemasterController;
use App\Http\Controllers\FriendsController;
use App\Http\Controllers\NewdecksController;
use App\Http\Controllers\OurdecksController;
use App\Http\Controllers\NewcardController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\DataUserController;
use Illuminate\Support\Facades\Auth;

Route::get('/',[HomeFLController::class,'showHome']);
Route::get('/about',[AboutFLController::class,'showAbout']);
Route::get('/contact',[ContactFlController::class,'showContact']);
// ĐĂNG NHẬP
Route::get('/signin', [LoginFlController::class, 'showSignin'])->name('signin.form');
Route::post('/signin', [LoginFlController::class, 'signin'])->name('signin');

// ĐĂNG KÝ
Route::get('/signup', [LoginFlController::class, 'showSignup'])->name('signup.form');
Route::post('/signup', [LoginFlController::class, 'signup'])->name('signup');

// ĐĂNG XUẤT
Route::post('/logout', [LoginFlController::class, 'logout'])->name('logout');
Route::post('/logout', function () {
    Auth::logout(); // 🧠 Laravel xoá session đăng nhập
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/'); // 🔙 quay về trang landing page
})->name('logout');


// CÂU HỎI PROMPT
Route::get('/multistep',[LoginFlController::class,'showMultistep']);
Route::post('/save-data-user', [DataUserController::class, 'saveDataUser'])->name('saveDataUser');

//////////////////////////////////// USER //////////////////////////////////////
Route::get('/user', [UserController::class, 'showUser'])->name('user');

//////////////////////////////////// FRIEND ////////////////////////////////////
// Route::get('/friends/suggestions', [FriendController::class, 'suggestions'])->name('friends.suggestions');
Route::get('/friends',[FriendsController::class,'showFriends'])->name('friends');
Route::post('/friends/send-request', [FriendController::class, 'sendRequest'])->name('friends.sendRequest');

//////////////////////////////////// POST ////////////////////////////////////
Route::get('/post',[PostController::class,'showPost'])->name('post');

// New routes added
Route::get('/master',[UserController::class,'showMaster'])->name('master');
Route::get('/home-master',[HomemasterController::class,'showHomeMaster'])->name('home-master');
Route::get('/ourdecks',[OurdecksController::class,'showOurdecks'])->name('ourdecks');
Route::get('/notification',[NotificationController::class,'showNotification'])->name('notification');
Route::get('/connectword',[NewcardController::class,'showConnectWord'])->name('connectword');
Route::get('/copyword', [NewcardController::class, 'showCopyWord'])->name('copyword');
Route::get('/practice',[NewcardController::class,'showPractice'])->name('practice');

// /////////////////////////////////// CARD ///////////////////////////////////////
// new card route
Route::post('/vocabulary/store', [VocabularyController::class, 'store'])->name('vocabulary.store');
Route::get('/card',[CardController::class,'showCard']);
Route::get('/newcard',[VocabularyController::class,'getAllVocab'])->name('newcard');
Route::get('/newcard/{id}', [NewcardController::class, 'getCardsByStudySet'])->name('getByStudySet');
Route::post('/newcard/createcard/{id}',[NewcardController::class,'saveDataVocab'])->name('createcard');
// update card
Route::post('/card/{id}', [NewcardController::class, 'updateCard'])->name('card.update');
// delete card
Route::delete('/deletecard/{id}',[NewcardController::class, 'deleteCard'])->name('card.delete');
// game connect word



// ///////////////////////////////////// DECK ////////////////////////////////////////
// new deck route
route::post('/newdeck', [NewdecksController::class, 'createNewdeck'])->name('createNewdeck');
Route::get('/newdeck',[NewdecksController::class,'getAllStudyset'])->name('newdeck');
Route::get('/newdeck/{id}', [NewdecksController::class, 'getCardsByStudySet'])->name('getCardsByStudySet');
// update deck
Route::post('/decks/{id}', [NewdecksController::class, 'update'])->name('decks.update');
// delete deck
Route::delete('/deletedeck/{id}', [NewdecksController::class, 'deleteDeck'])->name('decks.delete');


// 
Route::post('/quiz/update', [NewdecksController::class, 'updateResult'])->name('quiz.update');