<?php

    /*
        for(init_counter; condition; update_statement){ ---> outer for loop

            for(init_counter; condition; update_statement){ --->inner for loop
             loop body
            }
        }   

        outerloop -> creates row
        innerloop -> creates column
    */
    echo "<table border=1>";
        for($row = 1; $row <= 5; $row++) {//puter for loopwill create row
            echo "<tr>";
            for($col =1; $col <= 5; $col++){ // inner for loop will create column
                echo "<td>*</td>";
            }
            echo"</tr>";
        }
    echo "</table>";
?>