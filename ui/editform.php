<?php 
function GetVal($array,$name)
{
    if (isset($array[$name]))
        return $array[$name];
    else
        return "";
}

?>

 <dt>Page Info<br/><img src="/img/page.jpg" class="icons" /></dt>
 <dd>
  <dl class="items">
     <dt>WebPage:</dt>      <dd><?php echo TextInput('webpage',$rows); ?></dd>    
     <dt>Vehicle Name:</dt> <dd><?php echo TextInput('vehicle_name',$rows); ?></dd>
     <dt>Nickname:</dt>     <dd><?php echo TextInput('vehicle_nickname',$rows); ?></dd>
  </dl>
 </dd>

 <dt>Base Vehicle<br/><img src="/img/ev1.jpg" class="icons" /></dt>
 <dd>
  <dl class="items">
     <dt>Type:</dt>         <dd><?php echo MakePopupList('vehicle_types','vehicle_type_id',GetVal($rows,'vehicle_type_id')); ?></dd>
     <dt>Make:</dt>         <dd><?php echo MakePopupList('makes','make_id',GetVal($rows,'make_id')); ?></dd>
     <dt>Year:</dt>         <dd><?php echo GetYears(GetVal($rows,'model_year'),'model_year'); ?></dd>
     <dt>Model:</dt>        <dd><?php echo TextInput('model',$rows); ?></dd>
     <dt>Description:</dt>  <dd><?php echo DescInput('vehicle_description',$rows); ?></dd>
     <dt>Drivetrain:</dt>   <dd><?php echo DescInput('drivetrain',$rows); ?></dd>
   </dl>
 </dd>

 <dt>Converter Info<br/><img src="/img/tools.jpg" class="icons" /></dt>
 <dd>
   <dl class="items">
     <dt>Powersource:</dt>  <dd><?php echo MakePopupList('powersource_types','powersource_type_id',GetVal($rows,'powersource_type_id')); ?></dd>
     <dt>Converter:</dt>    <dd><?php echo MakePopupList('converter','converter_id',GetVal($rows,'converter_id')); ?></dd>
     <dt>Manufacturer:</dt> <dd><?php echo MakePopupList('manufacture_types','manufacture_type_id', GetVal($rows,'manufacture_type_id')); ?></dd>
   </dl>
 </dd>


 <dt>Motor<br/><img src="/img/motors.jpg" class="icons" /></dt>
 <dd>
  <dl class="items">
    <dt>Brand:</dt>       <dd><?php echo MakePopupList('motor_brands','motor_brand_id', GetVal($rows,'motor_brand_id')); ?></dd>
    <dt>Type:</dt>        <dd><?php echo MakePopupList('motor_types','motor_type_id', GetVal($rows,'motor_type_id')); ?></dd>
    <dt>Model:</dt>       <dd><?php echo TextInput('motor_model',$rows); ?></dd>
    <dt>Description:</dt> <dd><?php echo DescInput('motor_description',$rows); ?></dd>
  </dl>
 </dd>

 <dt>Controller<br/><img src="/img/controller.jpg" class="icons" /></dt>
 <dd>
  <dl class="items">
    <dt>Brand:</dt>       <dd><?php echo MakePopupList('controller_brands','controller_brand_id',GetVal($rows,'controller_brand_id')); ?></dd>
    <dt>Model:</dt>       <dd><?php echo TextInput('controller_model',$rows); ?></dd>
    <dt>Description:</dt> <dd><?php echo DescInput('controller_description',$rows); ?></dd>
  </dl>
 </dd>


 <dt>Batteries<br/><img src="/img/battery.jpg" class="icons" /></dt>     
 <dd>
   <dl class="items">
    <dt>System Voltage:</dt> <dd><?php echo TextInput('system_volts',$rows); ?></dd>
    <dt>Count:</dt>          <dd><?php echo TextInput('battery_count',$rows); ?></dd>
    <dt>Brand:</dt>          <dd><?php echo MakePopupList('battery_brands','battery_brand_id',GetVal($rows,'battery_brand_id')); ?></dd>
    <dt>Model:</dt>          <dd><?php echo TextInput('battery_model',$rows); ?></dd>
    <dt>Battery Voltage:</dt><dd><?php echo TextInput('battery_voltage',$rows); ?></dd>
    <dt>Type:</dt>           <dd><?php echo MakePopupList('battery_types','battery_type_id',GetVal($rows,'battery_type_id')); ?></dd>
    <dt>Description:</dt>    <dd><?php echo DescInput('battery_description',$rows); ?></dd>
  </dl>
 </dd>

 <dt>Charger<br/><img src="/img/charger.jpg" class="icons" /></dt> 
 <dd>
   <dl class="items">
    <dt>Brand:</dt>       <dd><?php echo MakePopupList('charger_brands','charger_make_id',GetVal($rows,'charger_make_id')); ?></dd>
    <dt>Model:</dt>       <dd><?php echo TextInput('charger_model',$rows); ?></dd>
    <dt>Description:</dt> <dd><?php echo DescInput('charger_description',$rows); ?></dd>
  </dl>
 </dd>


 <dt>DC/DC Converter<br/><img src="/img/dcdc.jpg" class="icons" /></dt>
 <dd>
   <dl class="items">
    <dt>Brand:</dt>       <dd><?php echo MakePopupList('dcdc_brands','dcdc_make_id',GetVal($rows,'dcdc_make_id')); ?></dd>
    <dt>Model:</dt>       <dd><?php echo TextInput('dcdc_model',$rows); ?></dd>
    <dt>Description:</dt> <dd><?php echo DescInput('dcdc_description',$rows); ?></dd>
  </dl>
 </dd>

 <dt>Speed<br/><img src="/img/evracing.jpg" class="icons" /></dt>      
 <dd>
  <dl class="items">
    <dt>Top Speed:</dt>    <dd><?php echo TextInput('top_speed',$rows,'size="3" maxsize="3"'); ?> (mph)</dd>
    <dt>Description:</dt>  <dd><?php echo DescInput('speed_comment',$rows); ?></dd>
    <dt>Acceleration:</dt> <dd><?php echo DescInput('acceleration',$rows); ?></dd>
  </dl>
 </dd>

 <dt>Range<br/><img src="/img/range.jpg" class="icons" /></dt>
 <dd>
  <dl class="items">
    <dt>Range:</dt>       <dd><?php echo TextInput('range',$rows,'size="3" maxsize="3"'); ?> (miles)</dd>
    <dt>Description:</dt> <dd><?php echo DescInput('range_comment',$rows); ?></dd>
  </dl>
 </dd>

 <dt>Watt Hours/Mile<br/><img src="/img/watthours.jpg" class="icons" /></dt>
 <dd>
  <dl class="items">
    <dt>Whr/Mile:</dt>    <dd><?php echo TextInput('watt_hours_per_mile',$rows,'size="4" maxsize="4"'); ?> (amps * volts)</dd>
    <dt>Whr Speed:</dt>   <dd><?php echo TextInput('watt_hours_speed',$rows,'size="3" maxsize="3"'); ?> (mph)</dd>
    <dt>Description:</dt> <dd><?php echo DescInput('watt_hours_comment',$rows); ?></dd>
  </dl>
 </dd>


 <dt>Weight<br/><img src="/img/scale.jpg" class="icons" /></dt>      
 <dd>
  <dl class="items">
    <dt>Curb Weight:</dt>  <dd><?php echo TextInput('curb_weight',$rows,'size="5" maxsize="5"'); ?> (lbs)</dd>
    <dt>Description:</dt>  <dd><?php echo DescInput('weight_comment',$rows); ?></dd>
  </dl>
 </dd>
 
 <dt>Odometer<br/><img src="/img/odometer.jpg" class="icons" /></dt>      
 <dd>
  <dl class="items">
    <dt>Start:</dt>       <dd><?php echo TextInput('odometer_start',$rows); ?></dd>
    <dt>Current:</dt>     <dd><?php echo TextInput('odometer_current',$rows); ?></dd>
  </dl>
 </dd>

 <dt>Misc<br/><img src="/img/misc.jpg" class="icons" /></dt>      
 <dd>
  <dl class="items">
    <dt>Seating Capacity:</dt> <dd><?php echo DescInput('seating_capacity',$rows); ?></dd>
    <dt>Tires:</dt>            <dd><?php echo DescInput('tires',$rows); ?></dd>
    <dt>Instrumentation:</dt>  <dd><?php echo DescInput('instrumentation',$rows); ?></dd>
    <dt>Heater:</dt>           <dd><?php echo DescInput('heater',$rows); ?></dd>
  </dl>
 </dd>


 <dt>Conversion<br/><img src="/img/timemoney.jpg" class="icons" /></dt>
 <dd>
  <dl class="items">
    <dt>Time:</dt>      <dd><?php echo DescInput('conversion_time',$rows); ?></dd>
    <dt>Cost:</dt>      <dd><?php echo DescInput('conversion_cost',$rows); ?></dd>
  </dl>
 </dd>

 <dt>Additional Features:</dt> <dd><textarea rows="15" cols="45" wrap="physical" class="inpt" name="additional_features"><?php echo GetVal($rows,'additional_features'); ?></textarea></dd>
 <dt>Comments:</dt>            <dd><textarea rows="15" cols="45" wrap="physical" class="inpt" name="comments"><?php echo GetVal($rows,'comments'); ?></textarea></dd>
 <dt>&nbsp;</dt>               <dd><input type="Submit" name="action" value="<?php echo $currentMode; ?>" ></dd>
 
</dl>
 
</form>
<br clear="both"/>
 

<div id="copyright">Copyright &copy; <?php echo date("Y"); ?> - by Mike Chancey</div>

</div>

</body>
</html>
