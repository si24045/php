<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>会員削除</title>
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
    $dbh=new PDO('sqlite:kadai.db');
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $dbh->exec('CREATE TABLE IF NOT EXISTS member(id INTEGER PRIMARY KEY,name TEXT,pass TEXT,email TEXT,address TEXT)');

    $sql='SELECT * FROM member WHERE id=?';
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
        print '会員名：';
        print $rec['name'];
        print '<br>';
        print 'メールアドレス：';
        print $rec['email'];
        print '<br>';
        print '住所：';
        print $rec['address'];
        print '<br>';
        print '<br>';
        print '<form method="post" action="member_delete_done.php">';
        print '<input name="id" type="hidden" value="'.$rec['id'].'">';
        print '<input type="button" onclick="history.back()" value="戻る">';
        print '<input type="submit" value="OK">';
        print '</form>';
    }
}
?>
</body>
</html>
