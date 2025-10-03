<?php

   //If the session is terminated, take the user to index.php

   session_start();
   
   if(session_destroy()) {
      header("Location: index.php");
   }
?>