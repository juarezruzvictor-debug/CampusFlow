<?php
require_once __DIR__.'/database.php';
function saveCatalog(PDO $pdo,array $data): string {
    $id=(int)($data['id']??0);
    $mode=$data['action']??'';
    $code=trim($data['code']??''); $name=trim($data['name']??'');
    try {
        if ($mode==='line') {
            $direction=trim($data['direction']??'');
            if (!$code || mb_strlen($code)>10 || !$name || mb_strlen($name)>100 || !$direction || mb_strlen($direction)>100) return 'Revisa código, nombre y sentido de la línea.';
            $values=[$code,$name,$direction,isset($data['active'])?1:0];
            if ($id) query($pdo,'UPDATE `lines` SET code=?,name=?,direction=?,active=? WHERE id=?',[...$values,$id]);
            else query($pdo,'INSERT INTO `lines` (code,name,direction,active) VALUES (?,?,?,?)',$values);
        } elseif ($mode==='stop') {
            if (!$code || mb_strlen($code)>20 || !$name || mb_strlen($name)>100) return 'Revisa el código y el nombre de la parada.';
            if ($id) query($pdo,'UPDATE stops SET code=?,name=? WHERE id=?',[$code,$name,$id]);
            else query($pdo,'INSERT INTO stops (code,name) VALUES (?,?)',[$code,$name]);
        } elseif ($mode==='link') {
            $order=filter_var($data['order']??'',FILTER_VALIDATE_INT);
            if (!$order || $order<1) return 'El orden debe ser un entero positivo.';
            $pair=[(int)($data['line']??0),(int)($data['stop']??0)];
            if (query($pdo,'SELECT 1 FROM line_stops WHERE line_id=? AND stop_id=?',$pair)->fetchColumn())
                query($pdo,'UPDATE line_stops SET stop_order=? WHERE line_id=? AND stop_id=?',[$order,...$pair]);
            else query($pdo,'INSERT INTO line_stops (line_id,stop_id,stop_order) VALUES (?,?,?)',[...$pair,$order]);
        } else return 'Operación desconocida.';
    } catch (PDOException $e) {
        if ($e->getCode()!=='23000') throw $e;
        return 'Código, sentido u orden repetido, o trayecto inexistente.';
    }
    return '';
}
