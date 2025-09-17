<?php 
namespace App\Http;

use Core\Controller;
use Core\View;
use App\Models\Productos;


class LandingController extends Controller
{

    

    public function index()
    {

        $users = (new Productos())->all();
        dd($users);
       return View::render('pages.home');
    }
}