<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>ＰＨＰ基礎</title>
</head>
<body>
<?php
$id=$_POST['id'];
$id= htmlspecialchars($id);

if($id=='')
{
    print 'idが入力されていません。<br>';
    print '<form>';
    print '<input type="button" onclick="history.back()" value="戻る">';
    print '</form>';
}
else
{
    $dbh=new PDO('sqlite:phpkiso.db');
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $dbh->exec('CREATE TABLE IF NOT EXISTS anketo(id INTEGER PRIMARY KEY,nickname TEXT,email TEXT,goiken TEXT)');

    $sql='SELECT * FROM anketo WHERE id=?';
    $stmt=$dbh->prepare($sql);
    $data[]=$id;
    $stmt->execute($data);

    $rec=$stmt->fetch(PDO::FETCH_ASSOC);
    $dbh=null;

    if($rec==false)
    {
        print '指定されたデータが見つかりません。<br>';
        print '<form>';
        print '<input type="button" onclick="history.back()" value="戻る">';
        print '</form>';
    }
    else
    {
        print '以下のデータを削除してよろしいですか？<br>';
        print '<br>';
        print 'id：';
        print $rec['id'];
        print '<br>';
        print 'ニックネーム：';
        print $rec['nickname'];
        print '<br>';
        print 'メールアドレス：';
        print $rec['email'];
        print '<br>';
        print 'ご意見：';
        print $rec['goiken'];
        print '<br>';
        print '<br>';
        print '<form method="post" action="sakujo.php">';
        print '<input name="id" type="hidden" value="'.$rec['id'].'">';
        print '<input type="button" onclick="history.back()" value="戻る">';
        print '<input type="submit" value="OK">';
        print '</form>';
    }
}
?>
</body>
</html>