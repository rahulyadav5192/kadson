
<!doctype html>
<html>
<head>
	<title>My Event Store</title>
	<style>
body {
	margin: 0;
	padding: 0;
	background: #e0e0e0;
}
ul {
	position: relative;
}
li {
}
div, p, a, li, td {
	-webkit-text-size-adjust: none;
}
#outlook a {
	padding: 0;
} /* Force Outlook to provide a "view in browser" menu link. */
body {
	margin: 0;
	padding: 0;
}
img {
	outline: none;
	text-decoration: none;
	border: none;
	-ms-interpolation-mode: bicubic;
}
a img {
	border: none;
}
.image_fix {
	display: block;
}
p {
	margin: 0px 0px !important;
}
table td {
	border-collapse: collapse;
}
table {
	border-collapse: collapse;
	mso-table-lspace: 0pt;
	mso-table-rspace: 0pt;
}
a {
}
/*STYLES*/
 @media only screen and (max-width:510px) {
.container {
	width: 320px !important;
}
	 .full-col {
		 width: 260px;
	 }
.full-width{
	width:320px;
	}
	 .med-width {width: 240px !important;}	 
	 .text-center {
		 text-align: center !important;
	 } 
.two-col, .two-col img{
		 width: 240px !important;
	 }
	 .mob-off, .mob-off img {
		 width:240px !important;
		 height: 1px;
	 }	
.border img {
		 width: 240px !important;
	 }
	 .fullsize {width: 100% !important}
     
     .text-center {
         text-align: center !important; 
     }
}

.sm-icon{
	
    color: #ffffff;
    
    display: inline-block;
    width: 30px;
    height: 30px;
    margin: 5px 5px 5px 0;
    border-radius: 50px;
    font-size: 15px;
    text-align: center;
    line-height: 31px;

}
</style>

<link href="//maxcdn.bootstrapcdn.com/font-awesome/4.1.0/css/font-awesome.min.css" rel="stylesheet">



	</head>
	<body>
<table class="container" style="background-color: #ffffff;" align="center" border="0" cellspacing="0" cellpadding="0" width="600">

    
    
<tr>
<td style="font-family: calibri, Arial, Helvetica; font-size: 13px; text-align: center; color: #000000; padding: 10px 20px;" bgcolor="#e0e0e0">

</td>
</tr>




<tr>
<td>
    <a href="https://myeventstore.co" target="_blank">
    <img class="full-width" src="https://myeventstore.co/public/frontend_theme/img/payment_email_header.png" alt="My Event Store" width="600" style="display: block;"> 
        </a>
        </td>
</tr>
        <tr><td  style="background: linear-gradient(46deg, #2196f3, #bafbfa75); padding: 5px 20px;font-family: calibri, Arial, Helvetica; font-size: 18px;  text-align: center; color: #ffffff; font-weight: bold; ">
PAYMENT SUCCESS
    </td></tr>
    
    <tr><td style="font-family: calibri, Arial, Helvetica; font-size: 14px; color: #000000; line-height: 18px; padding: 30px 20px 20px 20px; border-top: 1px solid #8c5da7;"> 

        <p>Dear <?=$mailContent['customer_name']?>,
            <br><br>
Thank you for using My Event Store!
            <br><br>
Successfully processed your payment of <?=$mailContent['amount']?> AED. 
</p>
        
        
        </td></tr>
    


    
    
    
    
<tr>
</tr>
    
    
    
<tr >
	<td style="padding: 20px ;">
        
        <table width="560" cellpadding="0" cellspacing="0" border="0" align="center" class="fullsize">
        <tr><td style="border: 1px solid   #2196f3;; font-family: calibri, Arial, Helvetica; font-size: 14px; font-weight: bold;text-align: center; color: #000000; padding: 20px;">
            
            <p style="font-size: 16px; font-weight: bold; color: #2196f3">
                
            <span>&nbsp;</span>
                &nbsp;
   BOOKING SUMMARY
                 &nbsp;
      <span>&nbsp;</span>
            </p>
			
			<br/>
    
    <table class="table" style="text-align: center; width: 100%;">
		<tr>
			<th style="padding-bottom: 2em;">SI. No.</th>
			<th style="padding-bottom: 2em;">ITEMS</th>
			<td style="padding-bottom: 2em;">QUANTITY</th>
			<td style="padding-bottom: 2em;">AMOUNT</th>
		</tr>
		<?php foreach($mailContent['purchased_items'] as $key=>$values) { ?>
			<tr style="border-bottom-style: dashed;">
				<td style="padding-top: 1em; padding-bottom: 2em;"><?=$key+1?></td>
				<th style="padding-top: 1em; padding-bottom: 2em;">
					<?=$values->item_name?></p>
				</th>
				<td style="padding-top: 1em; padding-bottom: 2em;"><?=$values->quantity?></td>
				<td style="padding-top: 1em; padding-bottom: 2em;"><?=$values->price?> AED</td>
			</tr>
			
		<?php } ?>
        <?php if($mailContent['is_promocode']==1){ ?>
				<tr>
					<td colspan="3" style="padding-top: 1em; padding-bottom: 2em; text-align: right;">Promocode </td>
					<td style="padding-top: 1em; padding-bottom: 2em;"> <?=$mailContent['promocode']?></td>
				</tr>
			<?php } ?>
			<?php if($mailContent['is_promocode']==1){ ?>
				<tr>
					<td colspan="3" style="padding-top: 1em; padding-bottom: 2em; text-align: right;">Reduction Percentage</td>
					<td style="padding-top: 1em; padding-bottom: 2em;"> <?=$mailContent['reduction_percentage']?> %</td>
				</tr>
			<?php } ?>
			<?php if($mailContent['is_delivery']==1){ ?>
				<tr>
					<td colspan="3" style="padding-top: 1em; padding-bottom: 2em; text-align: right;">Delivery Charge </td>
					<td style="padding-top: 1em; padding-bottom: 2em;"> <?=$mailContent['delivery_charge']?> AED</td>
				</tr>
				<tr>
					<td colspan="3" style="padding-top: 1em; padding-bottom: 2em; text-align: right;">Delivery Date</td>
					<td style="padding-top: 1em; padding-bottom: 2em;"> <?=$mailContent['delivery_date']?> </td>
				</tr>
			<?php } ?>
<!-- 				
					<tr>
					<td colspan="3" style="padding-top: 1em; padding-bottom: 2em; text-align: right;">No Of Days</td>
					<td style="padding-top: 1em; padding-bottom: 2em;"> <?//=$mailContent['days']?></td>
				</tr> -->
			<!-- <tr>
					<td colspan="3" style="padding-top: 1em; padding-bottom: 2em; text-align: right;">Transaction Charge</td>
					<td style="padding-top: 1em; padding-bottom: 2em;"> <?=$mailContent['bank_charge']?> AED</td>
				</tr> -->
			<tr>
				<td colspan="3" style="padding-top: 1em; padding-bottom: 2em; text-align: right;">Total price including VAT</td>
				<td style="padding-top: 1em; padding-bottom: 2em;"> <?=$mailContent['amount']?> AED</td>
			</tr>
	</table>
    </td>
	</tr>
</table>
        
        
    </td>
</tr>

    <tr style="border-bottom-color: #2196f3;
    border-bottom-style: solid;
    border-bottom-width: 1px;">
<td style="padding: 20px 20px 20px 20px; text-align: left; font-size: 15px; font-family: Helvetica, Arial, calibri;">
<p style="padding-bottom: 15px;">Thanks & Regards,</p>
<p>My Event Store Team</p>
</td>
</tr>
    
    


<tr>
<td style="padding: 10px 20px;">
<table align="left" border="0" cellspacing="0" cellpadding="0" >

<tr>
<td colspan="3" style=" font-family: calibri, Arial, Helvetica; font-size: 16px; font-weight: bold;text-align: center; color: #000000; padding: 10px 20px 0 20px">
        GENERAL
        
</td></tr>
<tr>
<td colspan="3" style=" font-family: calibri, Arial, Helvetica; font-size: 16px; font-weight: bold;text-align: center; color: #000000; padding: 10px 20px 0 20px">
        <a href="https://myeventstore.co/terms-and-conditions"> TERMS & CONDITIONS</a>
        
</td></tr>

</table>
<table align="right" border="0" cellspacing="0" cellpadding="0" >

<tr>
<td colspan="5" style=" font-family: calibri, Arial, Helvetica; font-size: 16px; font-weight: bold;text-align: center; color: #000000; padding: 10px 20px 0 20px">
        CONNECT WITH US
        
</td></tr>
<tr>
<td  style="text-align: center; padding: 5px;"><a class="sm-icon" href="https://www.facebook.com/myeventstore.co" target="_blank">  <img src="https://myeventstore.co/common/facebook.png" alt="" width="36"> </a></td>
<!--<td  style="text-align: center; padding: 5px;"><a class="sm-icon" href="https://twitter.com/ticketmagic_me" target="_blank"> <img src="https://myeventstore.co/common/twitter.png" alt="" width="36"> </a></td>
<td  style="text-align: center; padding: 5px;"><a class="sm-icon" href="https://www.youtube.com/channel/UCQ3cYH8epJ06sn5AeCbisww" target="_blank"> <img src="https://myeventstore.co/common/youtube.png" alt="" width="36"> </a></td>
--><td  style="text-align: center; padding: 5px;"><a class="sm-icon" href="https://www.instagram.com/myeventstore.co/?hl=en" target="_blank"> <img src="https://myeventstore.co/common/instagram.png" alt="" width="36"> </a></td>
<td  style="text-align: center; padding: 5px;"><a class="sm-icon" href="https://wa.me/971528736291" target="_blank"> <img src="https://myeventstore.co/common/whatsapp.png" alt="" width="36"> </a></td></tr>
</table>

</td>
</tr>
    

    
    
<tr>
<td style="padding: 10px 0; font-family: calibri, Arial, Helvetica; font-size: 12px; text-align: center; color: #363636;" bgcolor="#e0e0e0">
    
    
    </td>
</tr>

</table>

</body>
</html>