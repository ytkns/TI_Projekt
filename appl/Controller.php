<?php
 
namespace appl;
 
abstract class Controller {
  
   protected $css; 
   protected $menu; 
   protected $layout;
 
   function __construct() 
   {
          $this->css  = "<link rel=\"stylesheet\" href=\"css/main.css\" type=\"text/css\" media=\"screen\" >";
          
          $menu = new View('menu');
          $menu->user = $_SESSION['user'] ?? null;
          $this->menu = (string)$menu;

          $this->layout = new View('main');
          $this->layout->css = $this->css;
          $this->layout->menu = $this->menu;
          $this->layout->title = 'Kino';
   }

   protected function page($header, $view)
   {
       if (isset($_GET['partial']))
              return '<h1>' . htmlspecialchars($header, ENT_QUOTES, 'UTF-8') . '</h1>' . $view;
       
       $this->layout->header = $header;
       $this->layout->content = $view;
       return $this->layout;
   }
   
 
   static function http404() 
   {
          header('HTTP/1.1 404 Not Found');
          print '<!doctype html><html><head><title>404 Not Found</title></head><body><p>Invalid URL</p></body></html>';
          exit ;
   }
 
   function __call($name, $arguments)
   {
          self::http404();
   }
 
}
 
?>