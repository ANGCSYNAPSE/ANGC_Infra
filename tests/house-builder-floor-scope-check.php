<?php
require 'app/Services/HouseBuilderService.php';
use App\Services\HouseBuilderService as H;
$s=['build_rate'=>100,'groups'=>[['id'=>'k','name'=>'Kitchen','floors'=>null,'options'=>[['id'=>'mod','label'=>'Modular','price'=>200]]]],'rooms'=>[['id'=>'kroom','name'=>'Kitchen','floors'=>[0],'included'=>1,'max'=>2,'extra_price'=>100]],'extras'=>[['id'=>'old','name'=>'Old extra','price'=>999]]];
$sel=['floors'=>2,'floor_options'=>[0=>['k'=>'mod'],1=>['k'=>'mod'],2=>['k'=>'mod']],'extras'=>['old'=>1],'rooms'=>['kroom'=>[0=>[[],[]],1=>[[],[]],2=>[[],[]]]]];
$q=H::quote($s,0,100,$sel);
if(count($q['options'])!==1 || $q['options'][0]['price']!=200) throw new Exception('Material floor scope');
if(count($q['rooms'])!==1 || $q['rooms'][0]['added_total']!=100) throw new Exception('Room floor scope');
if($q['extras']!==[]) throw new Exception('Extras still priced');
$s['groups'][0]['floors']=[];
if(H::quote($s,0,100,$sel)['options']!==[]) throw new Exception('Empty floor scope');
$s['rooms'][0]['floors']=null;$s['groups'][0]['floors']=null;
if(count(H::quote($s,0,100,$sel)['options'])!==3) throw new Exception('Select all');
echo "Room/material scope, forged selections, select all and extras removal passed\n";

$s['rooms'][0]['floors']=[0];
$sel['floor_additions']=[1=>[' Kitchen ']];
$q=H::quote($s,0,100,$sel);
if(count($q['options'])!==2 || count($q['rooms'])!==2) throw new Exception('Linked floor additions not priced');
if($q['rooms'][1]['floor']!=='First floor') throw new Exception('Addition on wrong floor');
$roundTrip=H::quote($s,0,100,H::selection($q['selection']));
if($roundTrip['total']!==$q['total']) throw new Exception('Added floor selection not saved');
$sel['floor_additions']=[1=>['unknown name']];
if(count(H::quote($s,0,100,$sel)['options'])!==1) throw new Exception('Unknown name changed availability');
echo "Explicit floor additions, saved selections and unknown names passed\n";
