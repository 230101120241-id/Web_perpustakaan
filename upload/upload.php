<?php if(!empty($d['gambar'])){ ?>
    <img src="upload/<?= $d['gambar']; ?>" 
         class="img-fluid rounded"
         style="height:150px; width:100%; object-fit:cover;">
<?php } else { ?>
    <img src="https://via.placeholder.com/120x160" 
         class="img-fluid rounded">
<?php } ?>