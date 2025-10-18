<?php echo $this->session->flashdata('message');?>
<form action="<?php echo site_url('dashboard/save_import_excel')?>" method="post" enctype="multipart/form-data" role="form">
        <input type="file" id="import" name="import"></td>
        <input type="submit"  value="Import" name="save" /></td>         
 
</form>