
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Kupokea data kutoka kwenye Fomu na kuzisafisha (Sanitization)
    $food_name     = htmlspecialchars(trim($_POST['food_name']));
    $position      = htmlspecialchars(trim($_POST['position']));
    $position_info = htmlspecialchars(trim($_POST['position_detail']));
    $addition      = htmlspecialchars(trim($_POST['addition']));
    $feedback      = htmlspecialchars(trim($_POST['feedback']));
    $total_price   = htmlspecialchars(trim($_POST['total_price']));
    $order_time    = date("Y-m-d H:i:s");

    // Uhakiki mdogo: Kama mtumiaji hajachagua au kuandika chakula
    if (empty($food_name)) {
        header("Location: index.php?status=failed");
        exit();
    }

    // Kupanga data kwenye muundo wa Array
    $new_order = array(
        "muda" => $order_time,
        "chakula" => $food_name,
        "mahali" => $position,
        "maelezo_mahali" => $position_info,
        "ziada" => $addition,
        "maoni_shukrani" => $feedback,

        "bei_jumla" => "Tsh " . number_format($total_price) . "/="
    );

    $file_name = 'orders.json';

    // Kama faili tayari lipo, tunasoma data zilizopo kwanza
    if (file_exists($file_name)) {
        $current_data = file_get_contents($file_name);
        $array_data = json_decode($current_data, true);
        if(!is_array($array_data)) {
            $array_data = array();
        }
    } else {
        $array_data = array();
    }

    // Kuongeza oda mpya kwenye lile faili 
    $array_data[] = $new_order;

    // Kusave data zote upya kwenye faili la json
    $final_data = json_encode($array_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    
    if (file_put_contents($file_name, $final_data)) {
        // Ikishafanikiwa, inamrudisha mtumiaji kwenye index.php ikiwa na ujumbe wa Success
        header("Location: index.php?status=success");
    } else {
        // Ikifeli, inamrudisha na ujumbe wa Failed
        header("Location: index.php?status=failed");
    }
    exit();
} else {
    // Kama mtu akijaribu kuingia kwenye submit.php moja kwa moja bila form
    header("Location: index.php");
    exit();
}

// php for message pop-up
if($success){
    header("location: index.html? status=success");
    exit();
}else{
    header("location: index.html? status=failed");
    exit();
}
?>
