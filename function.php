<?php
// vars //
$entry_value = 'Initial String'; /// string to loop //
$target_letters = array(1,5,9); // the numbers are entered here will be applied with your style when looped //
// Function //
function stringArrConvert($string, $arr, $tag) {
  $split_string = str_split($string);
  $counter = 0;
  $return_string = [];
  // loop over string and match the array to add styles //
  foreach ($split_string as $val) {
    if(in_array($counter, $arr)) {
      // add your style, class etc to the selected entry array, I've added color red to simulate //  
      $val = "<span style='color: red;'>".$val."</span>";
    } 
    array_push($return_string, $val);
    $counter ++;
  }
  $return_string = implode("", $return_string);
  echo '<'.$tag.'/>' . $return_string . '</'.$tag.'/>';
}
echo 'Starting Value: '  . $entry_value;
stringArrConvert($entry_value, $target_letters, 'h2'); // accepts string, array targets & a html tag to wrap it in //
?>