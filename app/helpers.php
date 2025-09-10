<?php

if (!function_exists('overall_remark')) {
    function overall_remark($avg)
    {
        if ($avg >= 90) return 'OUTSTANDING';
        elseif ($avg >= 80) return 'EXCELLENT';
        elseif ($avg >= 70) return 'VERY GOOD';
        elseif ($avg >= 55) return 'SATISFACTORY';
        elseif ($avg >= 45) return 'MARGINAL';
        else return 'FAIL';
    }
}
