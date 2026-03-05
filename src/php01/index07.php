<?php
function judge ($score1, $score2, $score3)
{
    $totalscore = $score1 + $score2 + $score3;
    if($totalscore>210){
        echo "合計点は" . $totalscore . "点なので合格です";
    } else {
        echo "合計点は" . $totalscore . "点なので不合格です";
    }
}
echo (judge(8,60,90));

?>
</br>
<?php
function getSquareArea($base,$height)
{
    return $base * $height;
}

function getTriangleArea($base,$height)
{
    return $base * $height / 2;
}

function getTrapezoidArea($upperBase, $lowerBase, $height)
{
    return ($upperBase + $lowerBase) * $height / 2;
}
echo getSquareArea(5,5) . "\n";
echo getTriangleArea(7,8) . "\n";
echo getTrapezoidArea(4,5,4);

