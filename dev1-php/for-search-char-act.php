<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search char act</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  </head>
  <body>
        <form action="" method="post">
           <div class="card mt-5 w-25 mx-auto">
             <div class=card-header>
                <h1 class="h5">Vowel Counter</h1>
            </div>
            <div class="card-body">
                <input type="text" class="form-control" name="str" placeholder="Enter your word here" autofocus required>
                <button type="submit" name="btn_submit" class="mt-3">Submit</button>
            </div>
    
                <?php 
                if(isset($_POST['btn_submit'])){
                    $str = strtolower($_POST['str']); //小文字に直している　
                    $count = 0; // **「今のところ母音は 0個です」**というスタート地点を作るコード

                    for($i = 0; $i < strlen($str); $i++){ //母音かどうか１文字ずつ調べる　$i = 0 ーー＞「変数 $i を 0 に初期化（文字列の最初の文字から始める）」    $i < strlen($str) --> ｢$i が文字列 $str の長さより小さい間、繰り返す 」
                    // $str = "apple";         // 文字数は 5
                    // strlen($str) = 5;       // 長さ（文字数）は5

                    // $i = 0  → $i < 5 ✔️ → 処理 → $i++　a
                    // $i = 1  → $i < 5 ✔️ → 処理 → $i++ ap
                    // $i = 2  → $i < 5 ✔️ → 処理 → $i++ app
                    // $i = 3  → $i < 5 ✔️ → 処理 → $i++ appl
                    // $i = 4  → $i < 5 ✔️ → 処理 → $i++ apple
                    // $i = 5  → $i < 5 ❌ → 終了

                    // 文字数分だけループさせるために strlen($str) を使っています。
                    // $i を1ずつ増やして文字を1つずつ見るというのがこのループの基本の使い方です。

                    $char = substr($str, $i, 1); //PHPの substr() 関数は、文字列の一部分（サブストリング）を取り出すための関数 
                    // （例）$str = "apple";なら
                    // $char = substr($str, 0, 1); 　$i=0 の時　最初の１文字ーー＞ 'a'　  $i=1 の時　最初の１文字ーー＞’p’
                    if($char == "a" || $char == "e" || $char == "i" || $char == "o" || $char == "u"){
                        $count++; //母音が見つかる度に＋１する
                    } // **1文字ずつチェックして、母音が見つかるたびに $count++（＝1ずつ足す）**ので、最後に $count に母音の合計数が入るというわけです
                    }
                    echo "<div class='card-footer'>";
                    echo "WORD: $str <br>TOTAL NUMBER OF VOWELS: $count";
                    echo "</div>"; // $str ーー＞文字列（例：apple)
                }
                ?>
           </div>
        </form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
  </body>
</html>

