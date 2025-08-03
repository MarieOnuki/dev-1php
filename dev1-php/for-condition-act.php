<?php
#1
for($i = 1; $i <= 10; $i++){
    if ($i != 10 ) { //「！」論理否定（NOT）演算子
        if($i % 2 == 0) { // 偶数
            echo "$i."; // 偶数の後は”ドット”
        }else {         // 偶数以外（奇数）
            echo "$i-"; //奇数の後は”ハイフン”
    }
    }else{
        echo $i;
    }
}

echo "<hr>";

#2
for ($i = 1; $i < 10; $i++) {
    if ($i == 9) {
        echo "$i-", ++$i;
    }else{
        echo "$i-", ++$i, ".";
    }
}
?>