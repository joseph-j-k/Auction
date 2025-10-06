<?php
include("../Connection/Connection.php");

?>
<option >select</option>
<?php 
	$selQuery ="select * from tbl_subcategory where category_id='".$_GET['did']."'";
	$row=$conn->query($selQuery);
	while($data=$row->fetch_assoc())
	{
		?>
		<option value="<?php echo $data['subcategory_id']; ?>"><?php echo $data['subcategory_name']; ?></option>

		<?php
	}
	?>