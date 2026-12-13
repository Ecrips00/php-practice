<?php
// Q1 変数と文字列
$name = '「森田」';

echo "私の名前は $name です。";

// Q2 四則演算
$x = 5;
$y = 4;
$z = ($x * $y);

var_dump($x * $y);
var_dump($z / 2);

// Q3 日付操作
echo date('現在時刻は、Y年m月d日 H時i分s秒です。')

// Q4 条件分岐-1 if文
$device = 'mac';

if($device == 'mac'){
  echo '使用OSは、macです。';
}else{
  if($device == 'windows'){
  echo '使用OSは、windowsです';
}else{
  echo 'どちらでもありません。';
}
  }
// Q5 条件分岐-2 三項演算子
$age = 20;
$message = ($age > 18) ? '成人です' : '未成年です';

echo $message;

// Q6 配列
$var = '都道府県';

$arr = ['東京都', '神奈川県', '埼玉県', '千葉県', '栃木県', '群馬県', '茨城県', $var];

echo "{$arr[4]}と{$arr[3]}は関東地方の{$var}です。";

// Q7 連想配列-1
$PrefecturalCapital = ['東京都' => '新宿区', '神奈川県' => '横浜市', '千葉県' => '千葉市', '埼玉県' => 'さいたま市', '栃木県' => '宇都宮市', '群馬県' => '前橋市', '茨城県' => '水戸市'];
var_dump($PrefecturalCapital['東京都'], $PrefecturalCapital['神奈川県'], $PrefecturalCapital['千葉県'], $PrefecturalCapital['埼玉県'], $PrefecturalCapital['栃木県'], $PrefecturalCapital['群馬県'], $PrefecturalCapital['茨城県']);

// Q8 連想配列-2
$PrefecturalCapital = ['東京都' => '新宿区', '神奈川県' => '横浜市', '千葉県' => '千葉市', '埼玉県' => 'さいたま市', '栃木県' => '宇都宮市', '群馬県' => '前橋市', '茨城県' => '水戸市', '北海道' => '札幌市', '沖縄県' => '那覇市'];

if($PrefecturalCapital['埼玉県'] == 'さいたま市'){
  echo '埼玉県の県庁所在地は、さいたま市です。';
}
// Q9 連想配列-3
$PrefecturalCapital = ['東京都' => '新宿区', '神奈川県' => '横浜市', '千葉県' => '千葉市', '埼玉県' => 'さいたま市', '栃木県' => '宇都宮市', '群馬県' => '前橋市', '茨城県' => '水戸市', '北海道' => '札幌市', '沖縄県' => '那覇市'];

foreach($PrefecturalCapital as $prefecture => $capital){
  if($prefecture == '東京都' || $prefecture == '神奈川県' || $prefecture == '千葉県' || $prefecture == '埼玉県' || $prefecture == '栃木県' || $prefecture == '群馬県' || $prefecture == '茨城県'){
    echo "{$prefecture}の県庁所在地は、{$capital}です。 \n";
  }else{
    echo "{$prefecture}は関東地方ではありません。 \n";
  }
}

// Q10 関数-1
function sayHi($name = '鈴木')
{
  echo $name . 'さん、こんにちは。';
}

sayHi();
sayHi('佐藤');

// Q11 関数-2
function calcTaxInPrice($price)
{
  return $price * 1.1;
}

$price = 1000;

$taxInPrice = calcTaxInPrice($price);

echo "{$price}円の商品の税込価格は{$taxInPrice}円です。";

// Q12 関数とif文
function distinguishNum($number){
if($number % 2 == 0){
  return "$number は偶数です。 \n";
}else{
  return "$number は奇数です。 \n";
}
}

echo distinguishNum(11);
echo distinguishNum(24);
// Q13 関数とswitch文
function evaluateGrade($grade){
  switch($grade){

  case 'A':
  case 'B':
   return '合格です。';

  case 'C':
   return '合格ですが追加課題があります。';

  case 'D':
   return '不合格です。';

  default:
   return '判定不明です。講師に問い合わせてください。';
  }
}

echo evaluateGrade('A');
echo "\n";
echo evaluateGrade('!?');

code .
?>