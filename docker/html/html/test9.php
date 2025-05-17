<?php
//memo.php
$memo_file="memo.txt";

//フォームが送信された場合メモを保存
if ($_SERVER["REQUEST_METHOD"]=="POST"){
    $memo=$_POST["memo"];
    file_put_contents($memo_file,$memo);
    echo "メモを保存しました。\n";
}

//メモファイルが存在する場合、内容を表示
if (file_exists($memo_file)) {
    $memo = file_get_contents($memo_file);
    echo "現在のメモ:\n";
    echo $memo . "\n";
}else{
    echo "メモはまだ保存されていません。\n";
}

//メモの入力フォームを表示
echo "\nメモを入力してください(複数行可)。保存する場合は、保存ボタン押してください。\n";

?>


<form method="post">
    <textarea name="memo" rows="10" cols="50"><?php echo
    $memo; ?></textarea><br>
    <input type="submit" value="保存">
</form>
