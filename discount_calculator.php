<?php
/* 演習１ */
$original_price = 5000;
$discount_rate = 0.20;
$discount_amount = $original_price * $discount_rate;
$final_price = $original_price - $discount_amount;

$total = $original_price * (1 - $discount_rate);
echo "合計金額" . $total . "円<br>";


/* 演習２ */
$number = 3;

if ($number % 2 == 0) {
    echo "{$number}は偶数です";
} else {
    echo "{$number}は奇数です";
}


/* 演習3 */
$age = 25;
$is_member = true;
$is_student = false;

if ($age >= 18 && $is_member) {
    echo "割引が適用されます<br>";
}

if ($age >= 65 || $is_student) {
    echo "シニア・学生割引が適用されます<br>";
}


/* 演習4 */
$score = 100;
echo "初期スコア: {$score}点<br>";

$score += 50;  // ボーナスステージクリア
echo "ボーナス後: {$score}点<br>";

$score -= 30;  // ダメージ
echo "ダメージ後: {$score}点<br>";

$score *= 2;   // 2倍アイテム
echo "最終スコア: {$score}点<br>";



?>