<?php
session_start(); // Purane session ko access karne ke liye

// Saare session variables ko khatam karna
session_unset(); 

// Session ko poori tarah destroy karna
session_destroy(); 

// Home page par wapas bhejna
header("Location: home.php");
exit();
?>