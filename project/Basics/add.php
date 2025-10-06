<?php
$result= "";
if(isset($_POST['btn_submit']))
{
	$n1= $_POST['txt_num1'];
	$n2= $_POST['txt_num2'];
	$result= $n1+$n2;
}
?><form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>number1</td>
      <td><label for="txt_num1"></label>
      <input type="text" name="txt_num1" id="txt_num1" /></td>
    </tr>
    <tr>
      <td>number2</td>
      <td><label for="txt_num2"></label>
      <input type="text" name="txt_num2" id="txt_num2" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
    <tr>
      <td>result</td>
      <td><?php echo $result ?></td>
    </tr>
  </table>
  <label for="txt_num2"></label>
</form>
