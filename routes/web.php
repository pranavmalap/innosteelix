<?php



Route::get('/', function () {
    return view('pages.home');
})->name('home');


Route::get('/about-us', function () {
    return view('pages.about');
})->name('about');

Route::get('/career', function(){
    return view('pages.career');
})->name('career');

Route::get("/contact", function(){
    return view('pages.contact');
})->name('contact');

Route::post('/contact/submit', [App\Http\Controllers\QueryFormController::class, 'submit'])->name('queryform.submit');
Route::post('/footer-contact/submit', [App\Http\Controllers\ContactFormController::class, 'submit'])->name('footer.contact.submit');

Route:: get("/projects", function(){
    return view('pages.projects');
})->name('projects');

Route:: get("/standards-compliance", function(){
    return view('pages.standards');
})->name('standards');

Route:: get("/terms-of-use", function(){
    return view('pages.terms-of-use');
})->name('terms-of-use');

Route:: get("/privacy-policy", function(){
    return view('pages.privacy-policy');
})->name('privacy-policy');

Route:: get("/cookie-policy", function(){
    return view('pages.cookie-policy');
})->name('cookie-policy');

Route:: get("/disclaimer", function(){
    return view('pages.disclaimer');
})->name('disclaimer');


Route::get("/blogs", function(){
    return view('pages.blogs');
})->name('blogs');

Route::get("/service", function(){
    return view('pages.service');
})->name('service');

Route::view('/blog/steel-detailing-mistake', 'pages.blog.steel-detailing-mistake')->name('blog.steel-detailing-mistake');
Route::view('/service/service-flow', 'pages.service.service-flow')->name('service.service-flow');

Route::view('/service/structural-steel-detailing', 'pages.service.structural-steel-detailing')->name('service.ssd');
Route::view('/service/checking-services', 'pages.service.checking-services')->name('service.cs');
Route::view('/service/cost-effective-and-professional-solutions', 'pages.service.cost-effective-and-professional-solutions')->name('service.ceps');
Route::view('/service/building-Information-modeling', 'pages.service.building-Information-modeling')->name('service.bim');
Route::view('/service/connection-design', 'pages.service.connection-design')->name('service.cd');
Route::view('/service/structural-engineering', 'pages.service.structural-engineering')->name('service.se');
Route::view('/service/aisc-cisc', 'pages.service.aisc-cisc')->name('service.aisc-cisc');
Route::view('/service/estimation-services', 'pages.service.estimation-services')->name('service.es');
Route::view('/service/stick-modeling', 'pages.service.stick-modeling')->name('service.sm');
Route::view('/service/material-take-off', 'pages.service.mto')->name('service.mto');








//Innosteelix-routes 

//Testing a site on live server

Route::get('/clear-cache', function () {
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    Artisan::call('cache:clear');
    return 'Cleared!';
});




