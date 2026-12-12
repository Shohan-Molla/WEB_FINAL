<?php
// Clean every value that comes from a form
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}
?>
