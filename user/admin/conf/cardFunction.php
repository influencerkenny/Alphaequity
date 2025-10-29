<?php

function getCardStatus($status){
    if($status['card_status']==='1'){
        return '<button class="btn btn-success btn-sm">ACTIVE</button>';
    }elseif($status['card_status']==='2'){
        return '<button class="btn btn-primary btn-sm ">PROCESSING</button>';
    }elseif($status['card_status']==='3'){
        return '<button class="btn btn-danger btn-sm">ON HOLD</button>';
    }elseif($status['card_status']==='4'){
        return '<button class="btn btn-danger btn-sm">PAUSE</button>';
    }
}

function cardTypeName($card_number){
    if ((int)substr($card_number,'0','2')===52 || (int)substr($card_number,'0','2')===53){
        return "MASTER";
    }elseif ((int)substr($card_number,'0','2')===40){
        return "VISA";
    }elseif ((int)substr($card_number,'0','2')===67){
        return "MAESTRO";
    }elseif((int)substr($card_number,'0','2')===30){
        return "DINERS";
    }elseif((int)substr($card_number,'0','2')===62){
        return "UNIONPAY";
    }elseif((int)substr($card_number,'0','2')===37){
        return "AMERICAN EXPRESS";
    }elseif((int)substr($card_number,'0','2')===60){
        return "DISCOVER";
    }elseif((int)substr($card_number,'0','2')===35){
        return "JCB";
    }else{
        return 'INVALID';
    }
}




if(isset($_POST['pause_card'])){
    $status = 4;
    $sql2 = "UPDATE card SET card_status=:card_status WHERE user_id=:user_id";
    $stmt = $conn->prepare($sql2);
    $stmt->execute([
        'card_status'=>$status,
        'user_id'=>$user_id
    ]);
    if(true){
        notify_alert('Credit Card Successfully On Pause','success','3000','Close');
    }else{
        notify_alert('Sorry Something Went Wrong','danger','2000','Close');
    }
}

if(isset($_POST['active_card'])){
    $status = 1;

    $sql2 = "UPDATE card SET card_status=:card_status WHERE user_id=:user_id";
    $stmt = $conn->prepare($sql2);
    $stmt->execute([
        'card_status'=>$status,
        'user_id'=>$user_id
    ]);
    if(true){
        notify_alert('Credit Card Activate Successfully','success','3000','Close');
    }else{
        notify_alert('Sorry Something Went Wrong','danger','2000','Close');
    }
}

if(isset($_POST['card_request'])){
    $card_type = $_POST['card_type'];
    $card_reason = $_POST['card_reason'];
    $reference_id = uniqid('card',false);

    $sql2 = "INSERT INTO card_request (reference_id,user_id,card_type,card_reason) VALUES (:reference_id,:user_id,:card_type,:card_reason)";
    $stmt = $conn->prepare($sql2);
    $stmt->execute([
        'reference_id'=>$reference_id,
        'user_id'=>$user_id,
        'card_type'=>$card_type,
        'card_reason'=>$card_reason
    ]);

    if(true){
        notify_alert('Thanks Your Credit Have been on Process Successfully','success','4000','Close');
    }else{
        notify_alert('Sorry Something Went Wrong','danger','2000','Close');
    }
}
