<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
        "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
   <meta name="Author" content="Mike Chancey" />
   <title>EV List Photo Album Input Form</title>
   <style type="text/css" media="all">@import "/ui/adstyle.css";</style>
</head>
<body>


<div id="frame">

<h1>Add your EV to the EV List Photo Album!</h1>

<p><b>NOTE:</b> If you don't find something in the popup menu choices,
<br/>select <em>Other...</em> and put your information in the Description field.</p>

<form action="albumsubmission.php" method="post">

<dl id="forminput" >

 <dt>Owner Information<br/><img src="/img/owner.jpg" class="icons" /><br/><br/><br/><br/><img src="/img/map.jpg" class="icons" /></dt>
 <dd class="required">
   <dl class="items">
     <p id="reqnote">All fields in this block, except WebPage, are required.</p>
     <dt>Your Name:</dt>      <dd><input type="text" name="name" class="inpt" /></dd>
     <dt>WebPage:</dt>        <dd><input type="text" name="webpage" class="inpt" /></dd>
     <dt>Email Address:</dt>  <dd><input type="text" name="email" class="inpt" /></dd>
     <dt>Show Email:</dt>     <dd>
                                <input type="radio" name="EmailYN" value="Yes" checked="checked" /> Yes 
                                <input type="radio" name="EmailYN" value="No" /> No
                                <br /><small>(email address is displayed as an image to prevent spam)</small>
                              </dd>
    <dt>City:</dt>            <dd><input type="text" name="City" class="inpt" /></dd>
    <dt>State/Province:</dt>  <dd><input type="text" name="State" class="inpt" /></dd>
    <dt>Country:</dt>         <dd><input type="text" name="Country" class="inpt" /></dd>
  </dl>
 </dd>

 <dt>Base Vehicle<br/><img src="/img/ev1.jpg" class="icons" /></dt>
 <dd>
  <dl class="items">
     <dt>Nickname:</dt>         <dd><input type="text" name="vname" class="inpt" /></dd>
     <dt>Type:</dt>             <dd>%vehicletypes%</dd>
     <dt>Make:</dt>             <dd>%makes%</dd>
     <dt>Year:</dt>             <dd>%years%</dd>
     <dt>Model:</dt>            <dd><input type="text" name="vehModel" class="inpt" /></dd>
     <dt>Drivetrain:</dt>       <dd><input type="text" name="drivetrain" class="inpt" /></dd>
     <dt>Description:</dt>      <dd><input type="text" name="vehicle_description" class="inpt" /></dd>
   </dl>
 </dd>

 <dt>Converter Info<br/><img src="/img/tools.jpg" class="icons" /></dt>
 <dd>
   <dl class="items">
     <dt>Powersource:</dt>  <dd>%powersource%</dd>
     <dt>Converter:</dt>    <dd>%converter%</dd>
     <dt>Manufacturer:</dt> <dd>%manufacturetypes%</dd>
   </dl>
 </dd>


 <dt>Motor<br/><img src=/"img/motors.jpg" class="icons" /></dt>
 <dd>
  <dl class="items">
    <dt>Brand:</dt>       <dd>%motorbrands%</dd>
    <dt>Type:</dt>        <dd>%motortypes%</dd>
    <dt>Model:</dt>       <dd><input type="text" name="motor_model" class="inpt" /></dd>
    <dt>Description:</dt> <dd><input type="text" name="motor_description" class="inpt" /></dd>
  </dl>
 </dd>

 <dt>Controller<br/><img src="/img/controller.jpg" class="icons" /></dt>
 <dd>
  <dl class="items">
    <dt>Brand:</dt>       <dd>%controllers%</dd>
    <dt>Model:</dt>       <dd><input type="text" name="controller_model" class="inpt" /></dd>
    <dt>Description:</dt> <dd><input type="text" name="controller_description" class="inpt" /></dd>
  </dl>
 </dd>


 <dt>Batteries<br/><img src="/img/battery.jpg" class="icons" /></dt>     
 <dd>
   <dl class="items">
    <dt>Count:</dt>          <dd><input type="text" name="battery_count" class="inpt" /></dd>
    <dt>Brand:</dt>          <dd>%batterybrands%</dd>
    <dt>Voltage:</dt>        <dd><input type="text" name="battery_voltage" class="inpt" /></dd>
    <dt>Type:</dt>           <dd>%batterytypes%</dd>
    <dt>System Voltage:</dt> <dd><input type="text" name="voltage" class="inpt" /></dd>
  </dl>
 </dd>

 <dt>Charger<br/><img src="/img/charger.jpg" class="icons" /></dt> 
 <dd>
   <dl class="items">
    <dt>Brand:</dt>       <dd>%chargers%</dd>
    <dt>Model:</dt>       <dd><input type="text" name="charger_model" class="inpt" /></dd>
    <dt>Description:</dt> <dd><input type="text" name="charger_description" class="inpt" /></dd>
  </dl>
 </dd>


 <dt>DC/DC Converter<br/><img src="/img/dcdc.jpg" class="icons" /></dt>
 <dd>
   <dl class="items">
    <dt>Brand:</dt>       <dd>%dcdc%</dd>
    <dt>Model:</dt>       <dd><input type="text" name="dcdc_model" class="inpt" /></dd>
    <dt>Description:</dt> <dd><input type="text" name="dcdc_description" class="inpt" /></dd>
  </dl>
 </dd>

 <dt>Speed<br/><img src="/img/evracing.jpg" class="icons" /></dt>      
 <dd>
  <dl class="items">
    <dt>Top Speed:</dt>    <dd><input type="text" name="top_speed" size="3" maxsize="3" /> (mph)</dd>
    <dt>Description:</dt>      <dd><input type="text" name="speed_comment" class="inpt" /></dd>
    <dt>Acceleration:</dt> <dd><input type="text" name="acceleration" class="inpt" /></dd>
  </dl>
 </dd>

 <dt>Range<br/><img src="/img/range.jpg" class="icons" /></dt>
 <dd>
  <dl class="items">
    <dt>Range:</dt>       <dd><input type="text" name="range" size="3" maxsize="3" /> (miles)</dd>
    <dt>Description:</dt>     <dd><input type="text" name="range_comment" class="inpt" /></dd>
  </dl>
 </dd>

 <dt>Watt Hours/Mile<br/><img src="/img/watthours.jpg" class="icons" /></dt>
 <dd>
  <dl class="items">
    <dt>Volts:</dt>       <dd><input type="text" name="wh_volts" size="4" maxsize="4" /></dd>
    <dt>Amps:</dt>        <dd><input type="text" name="wh_amps"  size="4" maxsize="4"/></dd>
    <dt>Speed:</dt>       <dd><input type="text" name="wh_speed" size="3" maxsize="3"/></dd>
    <dt>Description:</dt>     <dd><input type="text" name="watt_hours_comment" class="inpt"/></dd>
  </dl>
 </dd>


 <dt>Weight<br/><img src="/img/scale.jpg" class="icons" /></dt>      
 <dd>
  <dl class="items">
    <dt>Curb Weight:</dt>  <dd><input type="text" name="curb_weight" size="5" maxsize="5" /> (lbs)</dd>
    <dt>Description:</dt>      <dd><input type="text" name="weight_comment" class="inpt" /></dd>
  </dl>
 </dd>
 
 <dt>Odometer<br/><img src="/img/odometer.jpg" class="icons" /></dt>      
 <dd>
  <dl class="items">
    <dt>Start:</dt>       <dd><input type="text" name="odometer_start" class="inpt" /></dd>
    <dt>Current:</dt>     <dd><input type="text" name="odometer_current" class="inpt" /></dd>
  </dl>
 </dd>

 <dt>Misc<br/><img src="/img/misc.jpg" class="icons" /></dt>      
 <dd>
  <dl class="items">
    <dt>Instrumentation:</dt>  <dd><input type="text" name="instrumentation" class="inpt" /></dd>
    <dt>Heater:</dt>           <dd><input type="text" name="heater" class="inpt" /></dd>
    <dt>Seating Capacity:</dt> <dd><input type="text" name="seating" class="inpt" /></dd>
    <dt>Tires:</dt>            <dd><input type="text" name="tires" class="inpt" /></dd>
  </dl>
 </dd>


 <dt>Conversion<br/><img src="/img/timemoney.jpg" class="icons" /></dt>
 <dd>
  <dl class="items">
    <dt>Time:</dt>      <dd><input type="text" name="conversion_time" class="inpt" /></dd>
    <dt>Cost:</dt>      <dd><input type="text" name="conversion_cost" class="inpt" /></dd>
  </dl>
 </dd>


 <dt>Additional Features:</dt> <dd><textarea rows="15" cols="45" class="inpt" name="addfeature"></textarea></dd>

 <dt>Comments:</dt>            <dd><textarea rows="15" cols="45" class="inpt" name="comments"></textarea></dd>
 
</dl>
 
</form>
<br clear="both"/>

<div id="copyright">Copyright &copy; 1997-%year% by Mike Chancey</div>
<div id="byJerry"><a href="http://www.evconvert.com/">code by jerry</a></div>
</div>
</body>
</html>
